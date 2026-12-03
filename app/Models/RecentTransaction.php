<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecentTransaction extends Model
{
    use \App\Models\Concerns\PreservesRecords;

    use HasFactory;
    protected $guarded = [];
    protected $casts = ['data' => 'array'];
    protected $appends = ['date', 'telegram_date', 'delivered_at'];

    const PENDING = 0;
    const COMPLETED = 1;


    public function getStatusTextAttribute()
    {
        return $this->status === self::PENDING ? 'Pending' : 'Completed';
    }

    public function getDateAttribute()
    {
        $date =  Carbon::parse($this->created_at)->format('H:i T');
        return $date;
    }

    public function getTelegramDateAttribute()
    {
        return Carbon::parse($this->created_at)->format('jS  M Y H:i:s T');
    }

    public function getDeliveredAtAttribute()
    {
        return Carbon::parse($this->updated_at)->format('jS  M Y H:i:s T');
    }
}
