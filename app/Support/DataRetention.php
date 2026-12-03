<?php

namespace App\Support;

use Illuminate\Support\Facades\Gate;

class DataRetention
{
    public static function configure(): void
    {
        Gate::before(static fn ($user, string $ability) => in_array($ability, [
            'delete', 'deleteAny', 'forceDelete', 'forceDeleteAny',
        ], true) ? false : null);

        foreach ([
            \Filament\Actions\DeleteAction::class,
            \Filament\Actions\ForceDeleteAction::class,
            \Filament\Tables\Actions\DeleteAction::class,
            \Filament\Tables\Actions\DeleteBulkAction::class,
            \Filament\Tables\Actions\ForceDeleteAction::class,
            \Filament\Tables\Actions\ForceDeleteBulkAction::class,
        ] as $action) {
            $action::configureUsing(static function ($component) {
                $component->hidden()->disabled()->authorize(static fn () => false);
            }, isImportant: true);
        }

        // This account has access only to operational tables. The ordinary
        // application account cannot DELETE, DROP or TRUNCATE business records.
        if (config('retention.runtime.username')) {
            config([
                'database.connections.mysql_runtime' => array_replace(
                    config('database.connections.mysql'),
                    [
                        'url' => null,
                        'username' => config('retention.runtime.username'),
                        'password' => config('retention.runtime.password'),
                    ],
                ),
                'session.connection' => 'mysql_runtime',
                'cache.stores.database.connection' => 'mysql_runtime',
                'cache.stores.database.lock_connection' => 'mysql_runtime',
                'queue.connections.database.connection' => 'mysql_runtime',
                'queue.batching.database' => 'mysql_runtime',
                'queue.failed.database' => 'mysql_runtime',
                'pulse.storage.database.connection' => 'mysql_runtime',
            ]);
            foreach (array_keys(config('auth.passwords', [])) as $broker) {
                config(['auth.passwords.'.$broker.'.connection' => 'mysql_runtime']);
            }
        }
    }
}
