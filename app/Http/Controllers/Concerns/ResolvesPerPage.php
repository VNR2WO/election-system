<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;

trait ResolvesPerPage
{
    /**
     * Resolve a validated pagination size from the request query string.
     */
    protected function resolvePerPage(Request $request, int $default = 10): int
    {
        $allowed = [5, 10, 15, 25, 50];
        $requested = $request->integer('per_page', $default);

        return in_array($requested, $allowed, true) ? $requested : $default;
    }
}
