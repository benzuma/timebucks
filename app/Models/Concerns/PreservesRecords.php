<?php

namespace App\Models\Concerns;

use App\Database\RetainedEloquentBuilder;
use Illuminate\Database\Eloquent\SoftDeletes;
use LogicException;

trait PreservesRecords
{
    use SoftDeletes;

    public function newEloquentBuilder($query)
    {
        return new RetainedEloquentBuilder($query);
    }

    public function forceDelete()
    {
        throw new LogicException('Permanent deletion of application records is disabled.');
    }

    public static function forceDestroy($ids)
    {
        throw new LogicException('Permanent deletion of application records is disabled.');
    }
}
