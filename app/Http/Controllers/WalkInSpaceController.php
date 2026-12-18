<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WalkInSpaceController extends Controller
{
    /**
     * Categories shown first in the filter chips, in this order. Any other category
     * used by a walk-in space is added after them.
     */
    private const CATEGORY_ORDER = ['Library', 'Study Space', 'Lounge', 'Surau', 'Café', 'Outdoor'];

    /**
     * How many spaces can be featured with a large photo.
     */
    private const MAX_FEATURED = 3;

    /**
     * The Walk-in Spaces page: places at UPSI that students use without booking.
     */
    public function __invoke(): View
    {
        $spaces = Facility::walkIn()->orderBy('name')->get();

        $featured = $spaces->where('is_featured', true)->take(self::MAX_FEATURED)->values();

        $categories = $this->categories($spaces);

        return view('facilities.walk-in', [
            'spaces' => $spaces,
            'featured' => $featured,
            'categories' => $categories,
            'groups' => $categories->filter(fn (array $category) => $category['count'] > 0)
                ->map(fn (array $category) => [
                    ...$category,
                    'spaces' => $spaces->where('category', $category['name'])->values(),
                ])
                ->values(),
            'heroPhotos' => $this->heroPhotos($featured, $spaces),
            'openCount' => $spaces->filter(fn (Facility $space) => $space->walkInStatus()['state'] === 'open')->count(),
            'nowLabel' => now()->format('g:i A'),
            'nowMinute' => Facility::minutesAfterMidnight(now()->format('H:i')),
        ]);
    }

    /**
     * Filter chips: the usual categories first, then any others in use, each with its count.
     *
     * @param  Collection<int, Facility>  $spaces
     * @return Collection<int, array{name: string, slug: string, count: int}>
     */
    private function categories(Collection $spaces): Collection
    {
        return collect(self::CATEGORY_ORDER)
            ->merge($spaces->pluck('category')->filter()->sort())
            ->unique()
            ->values()
            ->map(fn (string $name) => [
                'name' => $name,
                'slug' => Str::slug($name),
                'count' => $spaces->where('category', $name)->count(),
            ]);
    }

    /**
     * Up to two photos for the hero collage: featured spaces first, then any other space with a photo.
     *
     * @param  Collection<int, Facility>  $featured
     * @param  Collection<int, Facility>  $spaces
     * @return Collection<int, array{url: string, alt: string}>
     */
    private function heroPhotos(Collection $featured, Collection $spaces): Collection
    {
        return $featured->merge($spaces)
            ->unique('id')
            ->filter(fn (Facility $space) => $space->image_url)
            ->take(2)
            ->map(fn (Facility $space) => ['url' => $space->image_url, 'alt' => $space->name.', '.$space->location])
            ->values();
    }
}
