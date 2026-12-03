<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TelegramAdvert extends Model
{
    use \App\Models\Concerns\PreservesRecords;

    use HasFactory;

    protected $guarded = [];

}
