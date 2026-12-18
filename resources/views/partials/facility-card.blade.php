{{--
    One facility card for the Explore and Other Facilities pages.
    When a facility has more than one photo, the photos change every second
    while the mouse is over the card (see the slideshow script on the page).
--}}
@php
    $category = strtolower($facility->category);
    $name = strtolower($facility->name);

    if (str_contains($category, 'sport')) {
        $filterCategory = 'sports';
        $displayCategory = 'Sports';
        $emoji = match (true) {
            str_contains($name, 'badminton') => '🏸',
            str_contains($name, 'tenis'), str_contains($name, 'squash') => '🎾',
            str_contains($name, 'ragbi') => '🏉',
            str_contains($name, 'tampar'), str_contains($name, 'takraw') => '🏐',
            str_contains($name, 'keranjang') => '🏀',
            str_contains($name, 'jaring') => '🥅',
            str_contains($name, 'zon') => '🌳',
            default => '⚽',
        };
    } elseif (str_contains($category, 'seminar') || str_contains($category, 'meeting')) {
        $filterCategory = 'meeting';
        $emoji = '🗣️';
        $displayCategory = 'Meeting';
    } elseif (str_contains($category, 'lab')) {
        $filterCategory = 'lab';
        $emoji = '🧪';
        $displayCategory = 'Lab';
    } elseif (str_contains($category, 'library')) {
        $filterCategory = 'study';
        $emoji = '📚';
        $displayCategory = 'Library';
    } else {
        $filterCategory = 'study';
        $emoji = $facility->isWalkIn() ? '🛋️' : '📚';
        $displayCategory = $facility->isWalkIn() ? 'Study Space' : 'Study';
    }

    $isOpenNow = $facility->isOpenNow();
    $photos = $facility->galleryUrls();
@endphp

<article
    class="facility-card"
    data-name="{{ strtolower($facility->name.' '.$facility->location) }}"
    data-type="{{ $filterCategory }}"
    data-campus="{{ $facility->campus?->value }}"
    data-setting="{{ $facility->setting?->value }}"
    @if (count($photos) > 1) data-photos='@json($photos)' @endif
>

    <div class="facility-art">

        @if ($photos)
            <img class="photo" src="{{ $photos[0] }}" alt="{{ $facility->name }}" loading="lazy">
        @else
            <span class="emoji">{{ $emoji }}</span>
        @endif

        @if (! $facility->is_available)
            <span class="status unavailable">● Unavailable</span>
        @elseif ($facility->isWalkIn())
            <span class="status">● No booking needed</span>
        @else
            <span class="status">● Listed as available</span>
        @endif

        @if (count($photos) > 1)
            <span class="photo-count">{{ count($photos) }} photos</span>

            <span class="slide-dots" aria-hidden="true">
                @foreach ($photos as $photo)
                    <span @class(['active' => $loop->first])></span>
                @endforeach
            </span>
        @endif

    </div>

    <div class="facility-body">

        <div class="facility-top">
            <div>
                <h3>{{ $facility->name }}</h3>
                <span class="category-label">{{ $displayCategory }}</span>
            </div>
        </div>

        <div class="badges">
            @if ($facility->campus)
                <span class="badge campus-{{ strtolower($facility->campus->value) }}">{{ $facility->campus->label() }}</span>
            @endif

            @if ($facility->setting)
                <span class="badge">{{ $facility->setting->label() }}</span>
            @endif
        </div>

        <p class="facility-description">
            {{ $facility->description ?: 'Facility information will be updated soon.' }}
        </p>

        <div class="facility-meta">
            <span>📍 {{ $facility->location }}</span>

            @if ($facility->isWalkIn() && $facility->openingHours())
                <span>🕒 {{ $facility->openingHours() }}</span>
            @elseif ($facility->capacity)
                <span>👥 Up to {{ $facility->capacity }} people</span>
            @endif
        </div>

        <div class="facility-footer">

            @if ($facility->isWalkIn())
                <span @class(['availability', 'unavailable' => $isOpenNow === false || ! $facility->is_available])>
                    @if (! $facility->is_available)
                        Currently closed
                    @elseif ($isOpenNow === null)
                        Walk in any time
                    @else
                        {{ $isOpenNow ? 'Open now' : 'Closed now' }}
                    @endif
                </span>
            @else
                <span class="availability {{ $facility->is_available ? '' : 'unavailable' }}">
                    {{ $facility->is_available ? 'Booking required' : 'Currently unavailable' }}
                </span>
            @endif

            <a href="{{ route('facilities.show', $facility) }}" class="view-btn">View Details →</a>

        </div>

    </div>

</article>
