<?php

namespace Modules\Core\Repositories;

use Closure;
use Illuminate\Support\Facades\DB;
use Modules\Core\Exceptions\RepositoryException;
use Modules\Core\Repositories\Interfaces\BaseRepositoryInterface;
use Modules\Core\Services\CacheManager\CacheManager;
use Modules\Core\Traits\Filterable;

abstract class BaseRepository implements BaseRepositoryInterface
{
    use Filterable;

    public $model;
    public ?string $modelName;
    public ?string $modelKey;
    protected string $tableName;

    protected int $perPage = 25;
    protected bool $isCached = false;
    protected int $cacheTTl = 60; // 60 min

    protected CacheManager $cacheManager;

    /**
     * Initalize class properties
     *
     * @return void
     */
    public function __construct()
    {
        $this->modelName = $this->modelName ?? class_basename($this->model);
        $this->tableName = $this->model->getTable();
        $this->modelKey = $this->modelKey ?? $this->tableName;
        $this->boot();
    }

    public function boot(): void
    {
        $this->cacheManager = resolve(CacheManager::class, [
            "ttl" => $this->cacheTTl * 60,
            "isEnable" => $this->isCached,
            "model" => $this->model,
        ]);
    }

    /**
     * Get all data from database
     *
     * @param  Request $request
     * @param  array $with
     *
     * @return object
     */
    public function fetchAll(array $filterable = [], array $with = []): object
    {
        $this->validateFiltering($filterable);
        $rows = $this->model::query();

        $fetched = $this->cacheManager->make(
            relates: $with,
            callback: function () use ($rows, $filterable, $with) {
                return $this->getFiltered($rows, $filterable, $with);
            },
            identifier: [$filterable, $with]
        );

        return $fetched;
    }

    /**
     * Get object or redirect to 404.
     *
     * @param  mixed $id
     * @param  mixed $with
     *
     * @return object
     */
    public function fetch(int|string $id, array $with = []): object
    {
        $rows = $this->model::query();
        if ($with != []) {
            $rows = $rows->with($with);
        }

        $fetched = $this->cacheManager->make(
            relates: $with,
            callback: function () use ($rows, $id) {
                return $rows->findOrFail($id);
            },
            identifier: [$id, $with]
        );

        return $fetched;
    }

    /**
     * Update or Create
     *
     * @param  array $match
     * @param  array $data
     *
     * @return object
     */
    public function updateOrStore(array $match, array $data): object
    {
        $updated = $this->model->updateOrCreate($match, $data);

        $this->cacheManager->flushAllCache();

        return $updated;
    }

    /**
     * fetchOrStore
     *
     * @param  array $data
     *
     * @return object
     */
    public function fetchOrStore(array $data): object
    {
        $created = $this->model->firstOrCreate($data);

        $this->cacheManager->flushAllCache();

        return $created;
    }

    /**
     * store
     *
     * @param  array $data
     *
     * @return object
     */
    public function store(array $data): object
    {
        $created = $this->model->create($data)->fresh();

        $this->cacheManager->flushAllCache();

        return $created;
    }

    /**
     * Query database with id and update.
     *
     * @param  array $data
     * @param  string|int $id
     *
     * @return object
     */
    public function update(array $data, string|int $id): object
    {
        $updated = $this->model->whereId($id)->firstOrFail();
        $updated->update($data);

        $this->cacheManager->flushAllCache();

        return $updated;
    }

    /**
     * Bulk insert data.
     *
     * @param  array $data
     *
     * @return bool
     */
    public function insert(array $data): bool
    {
        $insert = DB::table($this->tableName)->insert($data);

        $this->cacheManager->flushAllCache();

        return $insert;
    }

    /**
     * Query database with id and delete.
     *
     * @param  int|string $id
     *
     * @return object
     */
    public function delete(int|string $id): object
    {
        $deleted = $this->fetch($id);
        $deleted->delete();

        $this->cacheManager->flushAllCache();

        return $deleted;
    }

    /**
     * Delete multiple entities by given conditions
     *
     * @param array $where
     *
     * @return mixed
     */
    public function deleteWhere(array $where): mixed
    {
        $this->applyConditions($where);
        $deleted = $this->model->delete();

        $this->cacheManager->flushAllCache();

        return $deleted;
    }

    /**
     * Query database with ids and delete. Returns count for deleted ids
     *
     * @param  int|string $ids
     *
     * @return int
     */
    public function bulkDelete(array $ids): int
    {
        $deleteCount = $this->model::destroy($ids);

        $this->cacheManager->flushAllCache();

        return $deleteCount;
    }

    /**
     * Query Database with id and force delete.
     *
     * @param int|string $id
     *
     * @return object
     */
    public function forceDelete(int|string $id): object
    {
        $deleted = $this->model->onlyTrashed()->findOrFail($id);
        $deleted->forceDelete();

        $this->cacheManager->flushAllCache();

        return $deleted;
    }

    /**
     * Query database with id and restore.
     *
     * @param  int|string $id
     *
     * @return object
     */
    public function restore(int|string $id): object
    {
        $deleted = $this->model->onlyTrashed()->findOrFail($id);
        $deleted->restore();

        $this->cacheManager->flushAllCache();

        return $deleted;
    }

    /**
     * Query database with ids and bulk restore. Returns count of restored query.
     *
     * @param  array $id
     *
     * @return int
     */
    public function bulkRestore(array $ids): int
    {
        $restoreCount = $this->model::withTrashed()
            ->whereIn("id", $ids)
            ->restore();

        $this->cacheManager->flushAllCache();

        return $restoreCount;
    }

    /**
     * Sync relations
     *
     * It dose not requires any event
     *
     * @param object $model
     * @param string $relation
     * @param mixed $attributes
     * @param boolean $detaching
     *
     * @return object
     */
    public function sync(
        object $model,
        string $relation,
        mixed $attributes,
        bool $detaching = true
    ): object {
        $model->{$relation}()->sync($attributes, $detaching);
        $this->cacheManager->flushAllCache();
        return $model;
    }

    /**
     * Sync relation without detaching.
     *
     * @param object $model
     * @param string $relation
     * @param array $attributes
     *
     * @return object
     */
    public function syncWithoutDetaching(object $model, string $relation, array $attributes): object
    {
        $this->sync($model, $relation, $attributes, false);
        return $model;
    }

    /**
     * Create related model through relationship
     *
     * @param object $parent
     * @param string $relation
     * @param array $data
     * @return mixed
     */
    public function createRelation(
        object $parent,
        string $relation,
        array $data
    ): mixed {
        $relationInstance = $parent->{$relation}();

        if (method_exists($relationInstance, 'create')) {
            $related = $relationInstance->create($data);
        }
        elseif (method_exists($relationInstance, 'createMany')) {
            $related = $relationInstance->createMany(is_array(reset($data)) ? $data : [$data]);
        }
        elseif (method_exists($relationInstance, 'attach')) {
            $parent->{$relation}()->attach($data);
            $related = $parent->{$relation}()->get();
        }
        else {
            throw new RepositoryException("Unsupported relation type for {$relation}");
        }

        $this->cacheManager->flushAllCache();

        return $related;
    }

    /**
     * Update related model through relationship
     *
     * @param object $parent
     * @param string $relation
     * @param mixed $data
     * @param ?string $id
     * @return mixed
     */
    public function updateRelation(
        object $parent,
        string $relation,
        array $data,
        ?string $id = null
    ): mixed {
        $relationInstance = $parent->{$relation}();

        if (in_array(class_basename(get_class($relationInstance)), ['HasOne', 'MorphOne'])) {
            $related = $relationInstance->firstOrFail();
            $related->update($data);
        } elseif (in_array(class_basename(get_class($relationInstance)), ['HasMany', 'MorphMany'])) {
            if (!$id) throw new RepositoryException("You must provide related ID for hasMany/morphMany update");
            $related = $relationInstance->findOrFail($id);
            $related->update($data);
        } else {
            throw new RepositoryException("Unsupported relation type for {$relation}");
        }

        $this->cacheManager->flushAllCache();

        return $related->fresh();
    }


    /**
     * Fetch by specific column
     *
     * @param string $column
     * @param mixed $value
     * @param array $with
     * @param boolean $multiple
     * @return mixed
     */
    public function getBy(
        string $column,
        mixed $value,
        array $with = [],
        bool $multiple = false
    ): mixed {

        $rows = $this->model::query();
        if ($with != []) {
            $rows = $rows->with($with);
        }
        $fetched = $this->cacheManager->make(
            relates: $with,
            callback: function () use ($rows, $column, $value, $multiple) {
                if (is_array($value)) {
                    $rows->whereIn($column, $value);
                } else {
                    $rows->where($column, $value);
                }
                if ($multiple) {
                    return $rows->get();
                } else {
                    return $rows->first();
                }
            },
            identifier: [$column, $value, $with, $multiple]
        );

        return $fetched;
    }


    /**
     * Applies the given where condition to the model
     *
     * @param array $where
     *
     * @return void
     */
    public function applyConditions(array $where): void
    {
        foreach ($where as $field => $value) {
            if (is_array($value)) {
                list($field, $condition, $val) = $value;
                // Clean input
                $condition = preg_replace('/\s\s+/', ' ', trim($condition));

                // Split to get the operator, syntax: "DATE >", "DATE =", "DAY <"
                $operator = explode(' ', $condition);
                if (count($operator) > 1) {
                    $condition = $operator[0];
                    $operator = $operator[1];
                } else {
                    $operator = null;
                }

                switch (strtoupper($condition)) {
                    case 'IN':
                        if (!is_array($val)) throw new RepositoryException("Input {$val} must be an array");
                        $this->model = $this->model->whereIn($field, $val);
                        break;
                    case 'NOTIN':
                        if (!is_array($val)) throw new RepositoryException("Input {$val} must be an array");
                        $this->model = $this->model->whereNotIn($field, $val);
                        break;
                    case 'DATE':
                        if (!$operator) $operator = '=';
                        $this->model = $this->model->whereDate($field, $operator, $val);
                        break;
                    case 'DAY';
                        if (!$operator) $operator = '=';
                        $this->model = $this->model->whereDay($field, $operator, $val);
                        break;
                    case 'MONTH':
                        if (!$operator) $operator = '=';
                        $this->model = $this->model->whereMonth($field, $operator, $val);
                        break;
                    case 'YEAR':
                        if (!$operator) $operator = '=';
                        $this->model = $this->model->whereYear($field, $operator, $val);
                        break;
                    case 'EXISTS':
                        if (!($val instanceof Closure)) throw new RepositoryException("Input {$val} must be closure function");
                        $this->model = $this->model->whereExists($val);
                        break;
                    case 'HAS':
                        if (!($val instanceof Closure)) throw new RepositoryException("Input {$val} must be closure function");
                        $this->model = $this->model->whereHas($field, $val);
                        break;
                    case 'HASMORPH';
                        if (!($val instanceof Closure)) throw new RepositoryException("Input {$val} must be closure function");
                        $this->model = $this->model->whereHasMorph($field, $val);
                        break;
                    case 'DOESNTHAVE':
                        if (!($val instanceof Closure)) throw new RepositoryException("Input {$val} must be closure function");
                        $this->model = $this->model->whereDoesntHave($field, $val);
                        break;
                    case 'DOESNTHAVEMORPH':
                        if (!($val instanceof Closure)) throw new RepositoryException("Input {$val} must be closure function");
                        $this->model = $this->model->whereDoesntHaveMorph($field, $val);
                        break;
                    case 'BETWEEN';
                        if (!is_array($val)) throw new RepositoryException("Input {$val} must be an array");
                        $this->model = $this->model->whereBetween($field, $val);
                        break;
                    case 'BETWEENCOLUMNS':
                        if (!is_array($val)) throw new RepositoryException("Input {$val} must be an array");
                        $this->model = $this->model->whereBetweenColumns($field, $val);
                        break;
                    case 'NOTBETWEEN':
                        if (!is_array($val)) throw new RepositoryException("Input {$val} must be an array");
                        $this->model = $this->model->whereNotBetween($field, $val);
                        break;
                    case 'NOTBETWEENCOLUMNS':
                        if (!is_array($val)) throw new RepositoryException("Input {$val} must be an array");
                        $this->model = $this->model->whereNotBetweenColumns($field, $val);
                        break;
                    case 'RAW';
                        $this->model = $this->model->whereRaw($val);
                        break;
                    default:
                        $this->model = $this->model->where($field, $condition, $val);
                }
            } else {
                $this->model = $this->model->where($field, '=', $value);
            }
        }
    }

}