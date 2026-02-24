<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Call extends Model
{
    use HasFactory;

    protected $fillable = [
        'notes',
        'stage',
    ];

    public function workTask()
    {
        return $this->hasOne(WorkTask::class);
    }
}
