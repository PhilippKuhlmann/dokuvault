<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\ParallelTesting;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    /**
     * Der Testclient sendet von sich aus "Accept-Language: en-us". Seit die
     * Oberflaeche uebersetzbar ist, antwortete sie deshalb englisch, und
     * Zusicherungen auf deutschen Text schlugen fehl. Deutsch ist die
     * Ausgangssprache; Tests, die eine andere brauchen, setzen den Kopf selbst
     * ueber withHeaders().
     */
    protected $defaultHeaders = ['Accept-Language' => 'de-DE,de'];

    /**
     * Tests with the demo mode on are recorded like visitors. One folder per
     * test process, outside the project: they wrote into the real
     * storage/app/demo-usage, and parallel processes into the same file.
     */
    protected function setUp(): void
    {
        parent::setUp();

        config(['app.demo_usage_path' => sys_get_temp_dir().'/dokuvault-demo-usage-'.(ParallelTesting::token() ?: 'serial')]);
    }
}
