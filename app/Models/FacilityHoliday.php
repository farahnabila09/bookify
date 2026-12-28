<?php

namespace App\Models;

use Database\Factories\FacilityHolidayFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A date or range of dates when a facility is closed, e.g. Hari Raya or maintenance.
 */
class FacilityHoliday extends Model
{
    /** @use HasFactory<FacilityHolidayFactory> */
    use HasFactory;

    protected $fillable = [
        'facility_id',
        'starts_on',
        'ends_on',
        'reason',
    ];

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
        ];
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    /**
     * Whether the holiday covers a date.
     */
    public function covers(Carbon $date): bool
    {
        return $date->toDateString() >= $this->starts_on->toDateString()
            && $date->toDateString() <= $this->ends_on->toDateString();
    }

    /**
     * The reason shown to students, or "Holiday" when the admin left it empty.
     */
    public function label(): string
    {
        return $this->reason ?: __('Holiday');
    }

    /**
     * The dates in words, e.g. "Fri, 1 Jan 2027" or "20 Mar – 22 Mar 2027".
     */
    public function dateRange(): string
    {
        if ($this->starts_on->isSameDay($this->ends_on)) {
            return $this->starts_on->translatedFormat('D, j M Y');
        }

        $startFormat = $this->starts_on->year === $this->ends_on->year ? 'j M' : 'j M Y';

        return $this->starts_on->translatedFormat($startFormat).' – '.$this->ends_on->translatedFormat('j M Y');
    }
}
