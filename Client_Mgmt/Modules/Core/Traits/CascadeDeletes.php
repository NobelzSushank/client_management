<?php

namespace Modules\Core\Traits;

trait CascadeDeletes
{
    protected static function bootCascadeDeletes(): void
    {
        static::deleting(function ($model) {
            foreach ($model->cascadeDeletes ?? [] as $relation) {
                $model->{$relation}()->delete();
            }
        });
    }
}