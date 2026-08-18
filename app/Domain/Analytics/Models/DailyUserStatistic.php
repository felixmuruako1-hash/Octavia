<?php

namespace App\Domain\Analytics\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * `date` is deliberately left uncast: Eloquent's 'date' cast serializes
 * on save using the connection's full datetime format ("Y-m-d H:i:s..."),
 * which then fails to match a plain "Y-m-d" string in a `where('date',
 * ...)` lookup — kept as a plain string end-to-end instead.
 */
class DailyUserStatistic extends Model
{
    protected $fillable = ['date', 'new_users', 'active_users', 'total_users', 'new_learners', 'new_mentors'];
}
