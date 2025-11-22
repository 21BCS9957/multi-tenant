<?php

namespace App\Traits;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Builder;

trait BelongsToTenant
{
    protected static function bootBelongsToTenant()
    {
        static::addGlobalScope('tenant', function (Builder $builder) {
            if (app()->bound('tenant')) {
                $tenant = app('tenant');
                
                if ($tenant && $tenant->isSharedDatabase()) {
                    $builder->where($builder->getModel()->getTable() . '.tenant_id', $tenant->id);
                }
            }
        });

        static::creating(function ($model) {
            if (app()->bound('tenant')) {
                $tenant = app('tenant');
                
                if ($tenant && $tenant->isSharedDatabase() && !$model->tenant_id) {
                    $model->tenant_id = $tenant->id;
                }
            }
        });
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
