<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\FacilityPhoto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FacilityPhotoGalleryTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->admin = User::factory()->admin()->create();
    }

    /**
     * @return array<string, mixed>
     */
    private function form(array $overrides = []): array
    {
        return [
            'name' => 'Gelanggang Badminton A1',
            'category' => 'Sports Facility',
            'location' => 'Kompleks Sukan',
            'campus' => 'KSAS',
            'setting' => 'indoor',
            'requires_booking' => '1',
            'is_available' => '1',
            ...$overrides,
        ];
    }

    public function test_admin_can_add_a_main_photo_and_three_more(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.facilities.store'), $this->form([
                'image' => UploadedFile::fake()->image('main.jpg'),
                'photos' => [
                    UploadedFile::fake()->image('one.jpg'),
                    UploadedFile::fake()->image('two.jpg'),
                    UploadedFile::fake()->image('three.jpg'),
                ],
            ]))
            ->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::firstOrFail();

        $this->assertCount(3, $facility->photos);
        $this->assertCount(4, $facility->galleryUrls());
        $this->assertSame($facility->image_url, $facility->galleryUrls()[0]);
        $facility->photos->each(fn (FacilityPhoto $photo) => Storage::disk('public')->assertExists($photo->path));
    }

    public function test_no_more_than_three_extra_photos(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.facilities.store'), $this->form([
                'photos' => array_map(fn (int $number) => UploadedFile::fake()->image("photo{$number}.jpg"), range(1, 4)),
            ]))
            ->assertSessionHasErrors('photos');

        $facility = Facility::factory()->create();
        FacilityPhoto::factory()->count(2)->for($facility)->create();

        $this->actingAs($this->admin)
            ->put(route('admin.facilities.update', $facility), $this->form([
                'name' => $facility->name,
                'photos' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
            ]))
            ->assertSessionHasErrors('photos');

        $this->assertSame(2, $facility->photos()->count());
    }

    public function test_admin_can_remove_extra_photos_and_add_new_ones_in_the_same_save(): void
    {
        $facility = Facility::factory()->create();
        $photos = collect(['facilities/a.jpg', 'facilities/b.jpg', 'facilities/c.jpg'])->map(function (string $path, int $index) use ($facility) {
            Storage::disk('public')->put($path, 'image');

            return FacilityPhoto::factory()->for($facility)->create(['path' => $path, 'sort_order' => $index + 1]);
        });

        $this->actingAs($this->admin)
            ->put(route('admin.facilities.update', $facility), $this->form([
                'name' => $facility->name,
                'remove_photos' => [$photos[0]->id],
                'photos' => [UploadedFile::fake()->image('new.jpg')],
            ]))
            ->assertSessionHasNoErrors();

        Storage::disk('public')->assertMissing('facilities/a.jpg');
        $this->assertSame(3, $facility->photos()->count());
        $this->assertSame('facilities/b.jpg', $facility->photos()->first()->path);
    }

    public function test_card_with_several_photos_gets_a_slideshow_and_detail_page_gets_thumbnails(): void
    {
        $facility = Facility::factory()->create(['image' => 'facilities/main.jpg']);
        FacilityPhoto::factory()->for($facility)->create(['path' => 'facilities/extra.jpg']);
        $student = User::factory()->create();

        $this->actingAs($student)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('data-photos=', false)
            ->assertSee('2 photos')
            ->assertSee('class="slide-dots"', false);

        $this->actingAs($student)
            ->get(route('facilities.show', $facility))
            ->assertOk()
            ->assertSee('class="thumb active"', false)
            ->assertSee(Storage::disk('public')->url('facilities/extra.jpg'));
    }

    public function test_card_with_one_photo_has_no_slideshow(): void
    {
        Facility::factory()->create(['image' => 'facilities/main.jpg']);

        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertOk()
            ->assertDontSee('data-photos=', false)
            ->assertDontSee('class="slide-dots"', false);
    }

    public function test_detail_boxes_are_separate_without_an_outer_panel(): void
    {
        $facility = Facility::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('facilities.show', $facility))
            ->assertOk()
            ->assertSee('class="detail"', false)
            ->assertDontSee('border: 1px solid #c3d0e4;', false);
    }
}
