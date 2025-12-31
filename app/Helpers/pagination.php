<?php


use Illuminate\Pagination\LengthAwarePaginator;

function get_pagination_info(LengthAwarePaginator $paginator): array {
    return [
        'pagination' => [
            'per_page' => $paginator->perPage(),
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'has_more_pages' => $paginator->hasMorePages(),
            'total_count' => $paginator->total(),
        ],
    ];
}
