<?php

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\File;

// retry_after was 90 seconds, the export of a large customer may run 900: a
// second worker took the job over while the first was still at it.
test('no worker takes over a job that is still running', function () {
    $longest = collect(File::allFiles(app_path('Jobs')))
        ->map(fn ($file) => (new ReflectionClass('App\\Jobs\\'.$file->getFilenameWithoutExtension()))->getDefaultProperties()['timeout'] ?? 60)
        ->max();
    $worker = collect(app(Schedule::class)->events())->first(fn ($e) => str_contains((string) $e->command, 'queue:work'));

    foreach (['database', 'beanstalkd', 'redis'] as $connection) {
        expect(config("queue.connections.$connection.retry_after"))->toBeGreaterThan($longest);
    }
    expect($worker->expiresAt * 60)->toBeGreaterThan($longest);
});
