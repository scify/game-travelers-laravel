<?php

declare(strict_types=1);

/*
 * Overrides for scify/laravel-health-endpoint. Every key that this file does
 * not set keeps the package default.
 */
return [
    'checks' => [
        // The application schedules no tasks of its own and needs no scheduler.
        'schedule' => false,
    ],
];
