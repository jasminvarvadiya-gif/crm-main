<?php
declare(strict_types=1);

final class SearchController
{
    public static function index(): void
    {
        $user = Auth::requireAuth();
        $q = Validator::cleanString($_GET['q'] ?? '', 120);
        $results = $q !== '' ? Report::globalSearch($q, $user) : [
            'leads' => [], 'contacts' => [], 'companies' => [], 'deals' => [],
        ];

        Blade::render('user.search', [
            'pageTitle' => 'Search Results — ' . APP_NAME,
            'activeNav' => '',
            'user'      => $user,
            'flash'     => Response::consumeFlash(),
            'query'     => $q,
            'results'   => $results,
        ]);
    }
}
