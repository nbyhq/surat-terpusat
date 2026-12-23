<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

final class Like
{
    /** Karakter escape "!" dipilih agar berlaku sama di MySQL dan SQLite. */
    public static function escape(string $term): string
    {
        return str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term);
    }

    public static function contains(string $term): string
    {
        return '%'.self::escape($term).'%';
    }

    /**
     * Tambahkan kondisi OR "kolom LIKE %kata%" untuk semua kolom.
     * Panggil di dalam closure where(...) agar tanda kurungnya benar.
     *
     * @param  \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder  $query
     */
    public static function anyColumn($query, array $columns, string $term): void
    {
        $pattern = self::contains($term);
        $grammar = DB::connection()->getQueryGrammar();

        foreach ($columns as $column) {
            $query->orWhereRaw($grammar->wrap($column)." like ? escape '!'", [$pattern]);
        }
    }
}
