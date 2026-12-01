<?php

namespace Tests;

use App\Models\Category;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Categories are cached for the request; each test starts from its own (rolled-back) database.
        Category::flushLookup();
    }
}
