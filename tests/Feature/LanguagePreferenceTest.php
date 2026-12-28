<?php

namespace Tests\Feature;

use App\Enums\Language;
use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LanguagePreferenceTest extends TestCase
{
    use RefreshDatabase;

    private function makeFacility(): Facility
    {
        return Facility::create([
            'name' => 'Bilik Seminar A',
            'category' => 'Seminar Room',
            'location' => 'Kampus UPSI',
            'capacity' => 40,
            'is_available' => true,
        ]);
    }

    public function test_student_can_choose_malay_on_the_profile_page(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('id="languageForm"', false)
            ->assertSee('Bahasa Melayu')
            ->assertSee('English');

        $this->actingAs($student)
            ->patch(route('profile.language'), ['language' => 'ms'])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('language_status', 'Halaman kini dalam Bahasa Melayu.');

        $this->assertSame(Language::Malay, $student->refresh()->language);
    }

    public function test_new_users_read_english(): void
    {
        $student = User::factory()->create();

        $this->assertSame(Language::English, $student->refresh()->language);

        $this->actingAs($student)
            ->get(route('home'))
            ->assertSee('Book a Facility')
            ->assertSee('Facilities to Book')
            ->assertSee('<html lang="en">', false);
    }

    public function test_student_pages_are_shown_in_malay(): void
    {
        $facility = $this->makeFacility();
        $student = User::factory()->create(['name' => 'Farah Nabila', 'language' => Language::Malay]);

        Booking::create([
            'user_id' => $student->id,
            'facility_id' => $facility->id,
            'requester_name' => $student->name,
            'requester_email' => $student->email,
            'booking_date' => now()->addDays(3)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'purpose' => 'Study group',
            'status' => 'approved',
        ]);

        $this->actingAs($student)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('<html lang="ms">', false)
            ->assertSee('Tempah Fasiliti')
            ->assertSee('Tempahan Saya')
            ->assertSee('Hai, Farah!')
            ->assertSee('Fasiliti untuk Ditempah')
            ->assertSee('Lihat Butiran')
            ->assertDontSee('Facilities to Book');

        $this->actingAs($student)
            ->get(route('facilities.show', $facility))
            ->assertOk()
            ->assertSee('Bilik Seminar')
            ->assertSee('Kapasiti')
            ->assertSee('40 orang')
            ->assertSee('Mohon Tempahan');

        $this->actingAs($student)
            ->get(route('bookings.create', $facility))
            ->assertOk()
            ->assertSee('Maklumat Tempahan')
            ->assertSee('Kumpulan belajar');

        $this->actingAs($student)
            ->get(route('bookings.index'))
            ->assertOk()
            ->assertSee('Sejarah Tempahan')
            ->assertSee('Diluluskan')
            ->assertSee('Kumpulan belajar');

        $this->actingAs($student)
            ->get(route('facilities.walk-in'))
            ->assertOk()
            ->assertSee('Semua ruang')
            ->assertSee('Kosongkan semua penapis');
    }

    public function test_validation_errors_are_in_malay(): void
    {
        $facility = $this->makeFacility();
        $student = User::factory()->create(['language' => Language::Malay]);

        $this->actingAs($student)
            ->from(route('bookings.create', $facility))
            ->post(route('bookings.store', $facility), [])
            ->assertSessionHasErrors(['booking_date' => 'Ruangan tarikh tempahan wajib diisi.']);
    }

    public function test_language_must_be_english_or_malay(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->patch(route('profile.language'), ['language' => 'fr'])
            ->assertSessionHasErrors('language');

        $this->assertSame(Language::English, $student->refresh()->language);
    }

    public function test_admins_and_guests_see_english(): void
    {
        $admin = User::factory()->admin()->create(['language' => Language::Malay]);

        $this->actingAs($admin)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertDontSee('id="languageForm"', false)
            ->assertSee('Profile information');

        auth()->logout();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('Book a Facility');
    }
}
