<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkoutHistory extends Model
{
    protected $table = 'workout_histories';

    protected $fillable = [
        'user_id',
        'd',
        'dur',
        'kcal',
        'tipo',
    ];

    protected $casts = [
        'd' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(FitpanelUser::class, 'user_id', 'id');
    }
}
