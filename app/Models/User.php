<?php

namespace App\Models;

use App\Enums\Language;
use App\Enums\Theme;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable(['name', 'email', 'password', 'role', 'avatar', 'theme', 'language'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $attributes = [
        'theme' => 'light',
        'language' => 'en',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'theme' => Theme::class,
            'language' => Language::class,
        ];
    }

    /**
     * Names are saved in capital letters with single spaces, e.g. "  siti  aminah " becomes "SITI AMINAH",
     * so every name looks the same on bookings, emails and admin lists.
     */
    protected function name(): Attribute
    {
        return Attribute::set(fn (?string $value) => $value === null
            ? null
            : mb_strtoupper(preg_replace('/\s+/u', ' ', trim($value))));
    }

    /**
     * Public URL of the profile photo, or null when the user has not uploaded one.
     */
    protected function avatarUrl(): Attribute
    {
        return Attribute::get(fn () => $this->avatar ? Storage::disk('public')->url($this->avatar) : null);
    }

    /**
     * First word of the name with only its first letter capital, e.g. "Farah", for friendly greetings.
     */
    public function firstName(): string
    {
        return mb_convert_case(Str::before($this->name, ' '), MB_CASE_TITLE);
    }

    /**
     * The first letter of the name, shown when there is no profile photo.
     */
    public function initial(): string
    {
        return mb_strtoupper(mb_substr($this->name, 0, 1));
    }

    public function prefersDarkMode(): bool
    {
        return $this->theme === Theme::Dark;
    }

    /**
     * The bookings made by this user.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * The user's pending or approved booking, at any facility, that overlaps the given time.
     * A student may only hold one booking at a time.
     */
    public function bookingOverlapping(string $date, string $startTime, string $endTime): ?Booking
    {
        return $this->bookings()
            ->with('facility')
            ->whereDate('booking_date', $date)
            ->whereIn('status', ['pending', 'approved'])
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->orderBy('start_time')
            ->first();
    }
}
