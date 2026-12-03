<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Carbon\Carbon;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    use \App\Models\Concerns\PreservesRecords;

    use HasFactory, Notifiable;


    public function canAccessPanel(Panel $panel): bool
    {

        return  in_array(auth()->user()->email, config('app.admins'));
    }

    public   function address()
    {
        return $this->hasOne(Address::class);
    }


    public function comments()
    {
        return $this->hasMany(Comment::class);
    }


    public function getDateAttribute()
    {
        return Carbon::parse($this->created_at)->format('F jS, Y');
    }


    public function getWebPushAttribute()
    {
        return $this->sw ? 'SUBSCRIBED' : 'NOT SUBSCRIBED';
    }

    protected $appends = [
        'firstname',
        'fake_id',
        'web_push',
        'date'
    ];

    public function getFakeIdAttribute()
    {
        return 'AED' . 33454 + $this->id;
    }

    public function getFirstnameAttribute()
    {
        return strtok($this->name, ' ');
    }

    public static function withdrawals($id = null)
    {
        return Transaction::where('user_id', $id ?? auth()->id())->where(function ($query) {
            return $query->where('type', Transaction::WITHDRAW)->orWhere('type', Transaction::CARD_WITHDRAWAL);
        })->latest()->get();
    }


    public function withdrawTracking()
    {
        return $this->hasOne(WithdrawTracking::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }


    public function referrees()
    {
        return $this->hasMany(Referral::class, 'referrer_id', 'id');
    }

    public function referral()
    {
        return $this->hasOne(Referral::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class)->latest();
    }

    public function account()
    {
        return $this->hasOne(Account::class);
    }

    public function videos()
    {
        return $this->hasMany(VideoUser::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    // protected $fillable = [
    //     'name',
    //     'email',
    //     'password',
    // ];

    protected $guarded = [];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'sw' => 'array'
        ];
    }
}
