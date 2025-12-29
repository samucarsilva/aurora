<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait GeneratesUniqueSlug
{

    /**
     * Generate a unique slug for a given column.
     */

    public static function generateUniqueSlug(
        string $value, 
        string $column = 'slug',
        ?string $separator = '-'
    ): string {

        $baseSlug = Str::slug($value, $separator);
        $slug = $baseSlug;
        $counter = 1;

        while (static::where($column, $slug)->exists()) {
            $slug = $baseSlug . $separator . $counter;
            $counter++;
        }

        return $slug;
    }

}