<?php

namespace Modules\Core\Traits;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\Resources\MissingValue;
use JsonSerializable;

trait CustomResource
{
    /**
     * Customize transformer resource keys.
     *
     * @param  ?object|array  $data
     */
    public static function customMake(object|array $data, array $fields): array|MissingValue
    {
        $resource = $data;
        if (is_array($resource)) {
            $resource = (object) $data;
        }
        if ($data instanceof Arrayable) {
            $data = $data->toArray();
        } elseif ($data instanceof JsonSerializable) {
            $data = $data->jsonSerialize();
        } elseif ($data instanceof MissingValue || $data == null) {
            return new MissingValue;
        }

        return array_merge_recursive(...array_map(function ($field) use ($resource) {
            return [
                $field => $resource->{$field},
            ];
        }, $fields));
    }

    /**
     * CustomRelationResource
     */
    public function customRelationResource(
        string $field,
        string $resource,
        array $fields
    ): array|MissingValue {
        return $resource::customMake($this->whenLoaded($field), $fields);
    }
}