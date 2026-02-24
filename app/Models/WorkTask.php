<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'call_id',
        'resolution_type_id',
        'work_started_at',
        'work_completed_at',
    ];

    public function call()
    {
        return $this->belongsTo(Call::class);
    }

    public function resolutionType()
    {
        return $this->belongsTo(ResolutionType::class);
    }
}
