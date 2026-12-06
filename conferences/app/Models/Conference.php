<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

class Conference extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'speaker',
        'date',
        'time',
        'address',
    ];

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'users_conferences')
            ->withTimestamps();
    }

    public function isUpcoming(): bool
    {
        $startsAt = Carbon::parse(
            $this->date.' '.$this->time,
            'Europe/Vilnius'
        );

        return now('Europe/Vilnius')->lt($startsAt);
    }
}
