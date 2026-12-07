<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Cache;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // The public endpoints cache to the file store on disk, so
        // clear it per test or one test would read another test's
        // data after RefreshDatabase wipes the tables.
        Cache::store('file')->flush();
    }
}
