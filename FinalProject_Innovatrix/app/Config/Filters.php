<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\CSRF;
use App\Filters\AuthFilter;

class Filters extends BaseFilters
{
    public array $aliases = [
        'csrf' => CSRF::class,
        'auth' => AuthFilter::class,
    ];

    public array $required = [
        'before' => [],
        'after' => [],
    ];

    public array $globals = [
        'before' => ['csrf'],
        'after' => [],
    ];
}