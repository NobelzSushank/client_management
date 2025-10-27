<?php

namespace Modules\Core\Repositories\Interfaces;

interface BaseRepositoryInterface
{
    public function fetchAll(array $filterable = [], array $with = []): object;

    public function fetch(int|string $id, array $with = []): object;

    public function updateOrStore(array $match, array $data): object;

    public function fetchOrStore(array $data): object;

    public function store(array $data): object;

    public function update(array $data, int|string $id): object;

    public function insert(array $data): bool;

    public function delete(int|string $id): object;

    public function bulkDelete(array $ids): int;

    public function deleteWhere(array $where): mixed;

    public function forceDelete(int|string $id): object;

    public function restore(int|string $id): object;

    public function bulkRestore(array $ids): int;

    public function sync(
        object $model,
        string $relation,
        mixed $attributes,
        bool $detaching = true
    ): object;

    public function syncWithoutDetaching(object $model, string $relation, array $attributes): object;

    public function createRelation(
        object $parent,
        string $relation,
        array $data
    ): mixed;

    public function updateRelation(
        object $parent,
        string $relation,
        array $data,
        ?string $id = null
    ): mixed;

    public function getBy(
        string $column,
        mixed $value,
        array $with = [],
        bool $multiple = false
    ): mixed;
}