{{--
    One facility card for the homepage (Book a Facility).
    When a facility has more than one photo, the photos change every second
    while the mouse is over the card (see the slideshow script on the page).
--}}
@php
    $category = strtolower($facility->category);
    $name = strtolower($facility->name);

    if (str_contains($category, 'sport')) {
        $filterCategory = 'sports';
        $displayCategory = __('Sports');
        $iconName = match (true) {
            str_contains($name, 'badminton') => 'shuttlecock',
            str_contains($name, 'tenis'), str_contains($name, 'squash') => 'racket',
            str_contains($name, 'ragbi') => 'ball',
            str_contains($name, 'tampar'), str_contains($name, 'takraw') => 'volleyball',
            str_contains($name, 'keranjang') => 'basketball',
            str_contains($name, 'jaring') => 'goal',
            str_contains($name, 'zon') => 'tree',
            default => 'ball',
        };
    } elseif (str_contains($category, 'seminar') || str_contains($category, 'meeting')) {
        $filterCategory = 'meeting';
        $iconName = 'chat';
        $displayCategory = __('Meeting');
    } elseif (str_contains($category, 'lab')) {
        $filterCategory = 'lab';
        $iconName = 'flask';
        $displayCategory = __('Lab');
    } elseif (str_contains($category, 'library')) {
        $filterCategory = 'study';
        $iconName = 'book';
        $displayCategory = __('Library');
    } else {
        $filterCategory = 'study';
        $iconName = $facility->isWalkIn() ? 'sofa' : 'book';
        $displayCategory = $facility->isWalkIn() ? __('Study Space') : __('Study');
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
            <span class="emoji"><x-icon :name="$iconName" stroke-width="1.15" /></span>
        @endif

        @if (! $facility->is_available)
            <span class="status unavailable">● {{ __('Unavailable') }}</span>
        @elseif ($facility->isWalkIn())
            <span class="status">● {{ __('No booking needed') }}</span>
        @else
            <span class="status">● {{ __('Listed as available') }}</span>
        @endif

        @if (count($photos) > 1)
            <span class="photo-count">{{ __(':count photos', ['count' => count($photos)]) }}</span>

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

        {{-- No description on the card so the photo can be bigger; it is shown in View Details --}}
        <div class="facility-meta">
            <span><x-icon name="pin" /> {{ $facility->location }}</span>

            @if ($facility->isWalkIn() && $facility->openingHours())
                <span><x-icon name="clock" /> {{ $facility->openingHours() }}</span>
            @elseif ($facility->capacity)
                <span><x-icon name="users" /> {{ __('Up to :count people', ['count' => $facility->capacity]) }}</span>
            @endif
        </div>

        @if (auth()->guest() && ! $facility->isWalkIn() && $facility->is_available)
            {{-- Guests can book too: the Book button opens the "Log in to book" pop-up on the homepage --}}
            <div class="facility-footer guest-actions">
                <a href="{{ route('facilities.show', $facility) }}" class="view-btn outline">View Details</a>

                <button type="button"
                        class="view-btn book-btn"
                        data-guest-book="{{ route('bookings.create', $facility) }}"
                        data-facility-name="{{ $facility->name }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                    Book
                </button>
            </div>
        @else
        <div class="facility-footer">

            @if ($facility->isWalkIn())
                <span @class(['availability', 'unavailable' => $isOpenNow === false || ! $facility->is_available])>
                    @if (! $facility->is_available)
                        {{ __('Currently closed') }}
                    @elseif ($facility->isClosedOn(today()))
                        {{ __('Closed today') }}
                    @elseif ($isOpenNow === null)
                        {{ __('Walk in any time') }}
                    @else
                        {{ $isOpenNow ? __('Open now') : __('Closed now') }}
                    @endif
                </span>
            @else
                <span class="availability {{ $facility->is_available ? '' : 'unavailable' }}">
                    {{ $facility->is_available ? __('Booking required') : __('Currently unavailable') }}
                </span>
            @endif

            <a href="{{ route('facilities.show', $facility) }}" class="view-btn">{{ __('View Details →') }}</a>

        </div>
        @endif

    </div>

</article>
