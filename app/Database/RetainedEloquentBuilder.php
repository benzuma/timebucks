<?php

namespace App\Database;

use Illuminate\Database\Eloquent\Builder;
use LogicException;

class RetainedEloquentBuilder extends Builder
{
    public function forceDelete()
    {
        throw new LogicException('Permanent deletion of application records is disabled.');
    }

    public function truncate()
    {
        throw new LogicException('Truncating application records is disabled.');
    }
}
