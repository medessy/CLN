<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

trait BelongsToCompanyScope
{
    public static function bootBelongsToCompanyScope(): void
    {
        static::addGlobalScope('company_scope', function (Builder $builder): void {
            if (app()->runningInConsole()) {
                return;
            }

            $user = Auth::user();

            if (! $user || $user->is_platform_super_admin || ! $user->current_company_id) {
                return;
            }

            $table = $builder->getModel()->getTable();
            if (static::hasCompanyColumn($builder->getModel())) {
                $builder->where("{$table}.company_id", $user->current_company_id);
            }
        });

        static::creating(function (Model $model): void {
            $user = Auth::user();

            if (! $user || $user->is_platform_super_admin) {
                return;
            }

            if (static::hasCompanyColumn($model) && ! $model->company_id) {
                $model->company_id = $user->current_company_id;
            }

            if (method_exists($model, 'getAttribute') && $model->getAttribute('group_id') === null && $user->current_group_id) {
                $model->setAttribute('group_id', $user->current_group_id);
            }
        });
    }

    private static function hasCompanyColumn(Model $model): bool
    {
        return Schema::hasColumn($model->getTable(), 'company_id');
    }
}
