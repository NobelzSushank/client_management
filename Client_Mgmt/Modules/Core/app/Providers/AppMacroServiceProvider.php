<?php

namespace Modules\Core\Providers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppMacroServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->macroQueryBuilderWhereLike();
        $this->macroCollectionPaginate();
        $this->macroCollectionNullify();
    }

    private function macroQueryBuilderWhereLike(): void
    {
        Builder::macro("whereLike", function ($attributes, string $searchTerm) {
            $this->where(function (Builder $query) use ($attributes, $searchTerm) {
                foreach (Arr::wrap($attributes) as $attribute) {
                    if (Str::contains($attribute, ".")) {
                        [$relation, $relationAttribute] = explode(".", $attribute, 2);
                        $query->orWhereHas($relation, function (Builder $subQuery) use ($relationAttribute, $searchTerm) {
                            $subQuery->where($relationAttribute, "LIKE", "%{$searchTerm}%");
                        });
                    } else {
                        $query->orWhere($attribute, "LIKE", "%{$searchTerm}%");
                    }
                }
            });

            return $this;
        });
    }

    private function macroCollectionPaginate(): void
    {
        if (!Collection::hasMacro("paginate")) {
            Collection::macro("paginate", function ($perPage, $total = null, $page = null, $pageName = "page") {
                $page = $page ?: LengthAwarePaginator::resolveCurrentPage($pageName);

                return new LengthAwarePaginator(
                    items: $this->forPage($page, $perPage),
                    total: $total ?: $this->count(),
                    perPage: $perPage,
                    currentPage: $page,
                    options: [
                        "path" => LengthAwarePaginator::resolveCurrentPath(),
                        "pageName" => $pageName,
                    ]
                );
            });
        }
    }

    private function macroCollectionNullify(): void
    {
        if (!Collection::hasMacro("nullify")) {
            Collection::macro("nullify", function () {
                return $this->map(function ($value) {
                    return (is_string($value) && trim($value) === "") ? null : $value;
                });
            });
        }
    }
}
