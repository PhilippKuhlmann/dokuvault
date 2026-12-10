<?php

namespace Tests;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Storage;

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
     * One folder per test process, outside the project, for whatever a test
     * stores without Storage::fake(): uploads, PDFs, exports. They landed in
     * the real storage/app, and a test of pdf:purge deleted the developer's
     * own exports there.
     *
     * The demo usage too: tests with the demo mode on are recorded like
     * visitors, and parallel processes wrote into the same file.
     *
     * By process id, not by the parallel token: the token starts at 1 in
     * every run, so two runs at the same time shared their folders.
     */
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'app.demo_usage_path' => $this->processPath('demo-usage'),
            'filesystems.disks.local.root' => $this->processPath('storage'),
        ]);
        Storage::forgetDisk('local');
    }

    protected function tearDown(): void
    {
        (new Filesystem)->deleteDirectory($this->processPath());

        parent::tearDown();
    }

    private function processPath(string $folder = ''): string
    {
        return rtrim(sys_get_temp_dir().'/dokuvault-tests-'.getmypid().'/'.$folder, '/');
    }
}
