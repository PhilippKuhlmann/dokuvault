<?php

use App\Models\Customer;
use App\Models\Site;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

/*
 * Title and banner come from one component each (x-page.title, x-banner).
 * Before, titles stood in two sizes and three colours, most of them as a plain
 * <div>, and the red box existed in five variants.
 */

test('every page has exactly one title', function () {
    $this->actingAs(adminUser());
    $customer = Customer::factory()->create();
    Site::factory()->create(['customer_id' => $customer->id]);

    $pages = collect(Route::getRoutes()->getRoutes())
        ->filter(fn ($route) => in_array('GET', $route->methods(), true) && in_array('web', $route->gatherMiddleware(), true))
        ->filter(fn ($route) => array_diff($route->parameterNames(), ['customer']) === [])
        // With {customer} only the pages of a customer, not admin/customer/{customer}/...
        ->map(fn ($route) => str_replace('{customer}', str_starts_with($route->uri(), 'admin') ? $customer->id : $customer->slug, $route->uri()));

    $wrong = [];
    $seen = 0;

    foreach ($pages as $uri) {
        $response = $this->get('/'.ltrim($uri, '/'));
        $html = $response->baseResponse instanceof Response ? (string) $response->getContent() : '';

        // Pages with the menu: not downloads, fragments or the sign-in sheet.
        if ($response->status() !== 200 || ! str_contains($html, '<aside')) {
            continue;
        }

        $seen++;
        if (($count = substr_count($html, '<h1')) !== 1) {
            $wrong[$uri] = $count;
        }
    }

    expect($wrong)->toBe([])->and($seen)->toBeGreaterThan(60);
});

test('no view builds its own title or message box', function () {
    $own = [];

    foreach (File::allFiles(resource_path('views')) as $file) {
        $path = $file->getRelativePathname();
        $blade = preg_replace('/\{\{--.*?--\}\}/s', '', $file->getContents());

        if (! in_array($path, ['components/page/title.blade.php', 'components/adminkachel.blade.php'], true) && preg_match('/class="[^"]*(text-3xl[^"]*font-CoconPro|font-CoconPro[^"]*text-3xl)/', $blade)) {
            $own[] = "$path: title";
        }

        // The delete section of a form, and a bubble at the copy button.
        if (! in_array($path, ['components/deletecard.blade.php', 'livewire/copy-password-button.blade.php'], true) && preg_match('/<\w+[^>]*class="[^"]*\bbg-red-50\b[^"]*"[^>]*role="alert"|@error\([^)]*\)\s*<\w+[^>]*\bbg-red-50\b/', $blade)) {
            $own[] = "$path: message box";
        }
    }

    expect($own)->toBe([]);
});
