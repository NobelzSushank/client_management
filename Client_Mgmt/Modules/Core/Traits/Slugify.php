<?php

namespace Modules\Core\Traits;

use Exception;
use Illuminate\Support\Str;

trait Slugify
{
    protected string $slugField = "slug";

    /**
     *
     * Slugify with current repository model.
     *
     * @param string $slugify
     * @param ?string $operator
     *
     * @return string
     */
    public function slugify(
        string $slugify,
        string $operator = "-",
        ?string $startParenthesis = null,
        ?string $endParenthesis = null,
        array $additionalQuery = []
    ): string {
        try {
            $slug = Str::slug($slugify, $operator);
            $original_slug = $slug;

            $allSlugs = $this->getRelatedSlugs(
                slugify: $slug,
                operator: $operator,
                additionalQuery: $additionalQuery
            );
            if ($allSlugs->contains("{$this->slugField}", $slug)) {
                $count = $allSlugs->count();

                while ($this->checkIfSlugExist($slug, $additionalQuery)) {
                    if (
                        $startParenthesis
                        && $endParenthesis
                    ) {
                        $slug = "{$original_slug}{$startParenthesis}{$count}{$endParenthesis}";
                    } else {
                        $slug = "{$original_slug}{$operator}{$count}";
                    }
                    $count++;
                }
                $slug = "{$slug}";
            }
        } catch (Exception $exception) {
            throw $exception;
        }

        return $slug;
    }

    /**
     *
     * Query related slug
     *
     * @param string $slugify
     *
     * @return object
     */
    private function getRelatedSlugs(
        string $slugify,
        ?string $operator = "-",
        ?string $startParenthesis = null,
        ?string $endParenthesis = null,
        array $additionalQuery = []
    ): object {
        try {
            if ($endParenthesis === "(") {
                $operator = '\\' . $startParenthesis;
                $endOperator = '\\' . $endParenthesis;
            } else {
                $operator = $operator;
                $endOperator = '';
            }
            $regex = '^' . $slugify . '(' . $operator . '[0-9]+' . $endOperator . ')?$';
            $rows = $this->model->whereRaw("{$this->slugField} RLIKE ?", [$regex]);
            if ($additionalQuery !== []) {
                $rows = $rows->where($additionalQuery);
            }
            $relatedSlugs = $rows->get();
        } catch (Exception $exception) {
            throw $exception;
        }

        return $relatedSlugs;
    }

    /**
     *
     * Check if slug exists.
     *
     * @param string $slugify
     *
     * @return bool
     */
    private function checkIfSlugExist(string $slugify, array $additionalQuery = []): bool
    {
        try {
            $rows = $this->model::where($this->slugField, $slugify);
            if ($additionalQuery !== []) {
                $rows = $rows->where($additionalQuery);
            }
            $exists = $rows->exists();
        } catch (Exception $exception) {
            throw $exception;
        }

        return $exists;
    }
}
