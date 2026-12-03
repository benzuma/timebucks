<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Video extends Model
{
    use \App\Models\Concerns\PreservesRecords;

    use HasFactory;

    protected $guarded = [];

    protected  $appends = [
        'image',
    ];

    public function getImageAttribute()
    {
        return  'https://img.youtube.com/vi/' . $this->code . '/maxresdefault.jpg';
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function fakeComments()
    {
        return $this->hasMany(FakeComment::class);
    }
}
