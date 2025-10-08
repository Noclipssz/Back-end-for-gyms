<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FitpanelUser extends Model
{
    protected $table = 'fitpanel_users';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'gym_id',
        'nome',
    ];

    public function gym()
    {
        return $this->belongsTo(Gym::class);
    }
}
