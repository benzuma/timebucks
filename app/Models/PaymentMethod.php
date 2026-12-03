<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use \App\Models\Concerns\PreservesRecords;

    use HasFactory;
    protected $fillable = [];
    protected $casts = [
        'countries' => 'array',
        'parameter' => 'array',
    ];

    protected $appends = ['inputs'];

    public function getInputsAttribute()
    {
        return $this->parameter;
    }

    protected $guarded = [];
}
