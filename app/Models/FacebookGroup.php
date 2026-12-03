<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class FacebookGroup extends Model
{
    use \App\Models\Concerns\PreservesRecords;

    use HasFactory;

    protected $guarded = [];

    public static function random()
    {

        $tableName = with(new static)->getTable();
        $allModels = self::where('active', true)->get();

        // dd($allModels);
        $completedModels = Cache::has($tableName) ?  [...Cache::get($tableName)] : [];
        $selectedModel = $allModels->random();

        $completedModels = array_filter($completedModels, function ($value) use ($allModels) {

            return $allModels->where('id', $value)->first();
        });

        if (count($completedModels) < $allModels->count()) {
            while (in_array($selectedModel['id'], $completedModels)) {
                $selectedModel = $allModels->random();
            }
        } else {
            $completedModels = [];
        }

        array_push($completedModels, $selectedModel['id']);
        Cache::put($tableName, $completedModels);

        return $selectedModel;
    }
}
