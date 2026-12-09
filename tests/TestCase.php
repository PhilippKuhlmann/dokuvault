<?php

namespace Tests;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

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
     *
     * By process id, not by the parallel token: the token starts at 1 in
     * every run, so two runs at the same time shared their folders.
     */
    protected function setUp(): void
    {
        parent::setUp();

        config(['app.demo_usage_path' => $this->demoUsagePath()]);
    }

    protected function tearDown(): void
    {
        (new Filesystem)->deleteDirectory($this->demoUsagePath());

        parent::tearDown();
    }

    private function demoUsagePath(): string
    {
        return sys_get_temp_dir().'/dokuvault-demo-usage-'.getmypid();
    }
}
