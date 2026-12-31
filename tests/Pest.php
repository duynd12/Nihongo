<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
| Feature tests boot the application and run against the MySQL test database
| (nihongo_testing), so MySQL-specific schema features are tested for real.
| Unit tests stay framework-free unless a file opts in.
*/
pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');
