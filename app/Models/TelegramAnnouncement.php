<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TelegramAnnouncement extends Model
{
    use \App\Models\Concerns\PreservesRecords;

    use HasFactory;
    protected $guarded = [];

    protected $casts = [
        'images' => 'array',
    ];
}
