<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResolutionType extends Model
{
  use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    public function workTasks()
    {
        return $this->hasMany(WorkTask::class);
    }
}
