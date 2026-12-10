<?php

use App\Livewire\ObjectModal;
use App\Models\Customer;
use App\Models\Site;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Livewire\Livewire;

/*
 * A label belongs to a field: a click on it goes there, and a screen reader
 * reads it out with the field. More than fifty labels only stood above theirs.
 */

/** Parsed HTML of a rendered component. */
function labelDom(string $html): DOMXPath
{
    $dom = new DOMDocument;
    @$dom->loadHTML('<?xml encoding="utf-8"?>'.$html);

    return new DOMXPath($dom);
}

/** Every label[for] meets exactly one visible field, and no id occurs twice. */
function expectLabelsReachFields(DOMXPath $xpath): void
{
    $labels = $xpath->query('//label[@for]');
    expect($labels->length)->toBeGreaterThan(0);

    foreach ($labels as $label) {
        $id = $label->getAttribute('for');
        expect($xpath->query("//*[self::input or self::textarea or self::button][@id='{$id}']")->length)->toBe(1, $id);
    }

    $ids = collect($xpath->query('//*[@id]'))->map(fn ($element) => $element->getAttribute('id'));
    expect($ids->duplicates()->values()->all())->toBe([]);
}

test('every label in the views names its field or wraps it', function () {
    $open = [];

    foreach (File::allFiles(resource_path('views')) as $file) {
        // Comments may mention tags. The label components only pass on what they are given.
        $blade = preg_replace('/\{\{--.*?--\}\}/s', '', $file->getContents());
        if (in_array($file->getRelativePathname(), ['components/input/label.blade.php', 'components/input/feldname.blade.php'], true)) {
            continue;
        }

        preg_match_all('/<(label|x-input\.label|x-input\.feldname)\b((?:[^>"\']|"[^"]*"|\'[^\']*\')*)>/s', $blade, $labels, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);

        foreach ($labels as [[$tag, $offset], [$name], [$attributes]]) {
            if (preg_match('/\s:?for="/', $attributes) || str_contains($attributes, 'tag="div"')) {
                continue;
            }

            $body = $name === 'label' ? strstr(substr($blade, $offset), '</label>', true) : '';
            if (! preg_match('/<(input|select|textarea|x-input\.)/', (string) $body)) {
                $open[] = $file->getRelativePathname().': '.preg_replace('/\s+/', ' ', $tag);
            }
        }
    }

    expect($open)->toBe([]);
});

test('every field in the views has a name', function () {
    $open = [];

    foreach (File::allFiles(resource_path('views')) as $file) {
        if (str_starts_with($file->getRelativePathname(), 'components/input/')) {
            continue;
        }

        // "->" would end the tag for the pattern below.
        $blade = str_replace('->', '', preg_replace('/\{\{--.*?--\}\}/s', '', $file->getContents()));
        preg_match_all('/<(x-input\.(?:field|text|select|mehrfachauswahl|textarea|file)|input|textarea|select)\b((?:[^>"\']|"[^"]*"|\'[^\']*\')*)>/s', $blade, $fields, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);

        foreach ($fields as [[$tag, $offset], , [$attributes]]) {
            // A placeholder is no name: it is gone with the first letter.
            if (preg_match('/type="(hidden|submit)"|aria-label=/', $attributes)) {
                continue;
            }

            $before = substr($blade, 0, $offset);
            $wrapped = (int) strrpos($before, '<label') > (int) strrpos($before, '</label>');
            $labelled = preg_match('/\sid="([^"]*)"/', str_replace(' :id=', ' id=', $attributes), $id) && str_contains($blade, 'for="'.$id[1].'"');

            if (! $wrapped && ! $labelled) {
                $open[] = $file->getRelativePathname().': '.preg_replace('/\s+/', ' ', $tag);
            }
        }
    }

    expect($open)->toBe([]);
});

test('in the form window every label reaches a field, and no id occurs twice', function (string $type) {
    $this->actingAs(adminUser());
    $customer = Customer::factory()->create();
    Site::factory()->create(['customer_id' => $customer->id]);

    $xpath = labelDom(Livewire::test(ObjectModal::class, ['typ' => $type, 'customer' => $customer])->call('neu')->html());

    expectLabelsReachFields($xpath);
})->with(fn () => array_keys(require __DIR__.'/../../config/forms.php'));

test('the components embedded in the form window keep their ids apart', function () {
    $this->actingAs(adminUser());
    $customer = Customer::factory()->create();
    $server = rackTestServer($customer, Site::factory()->create(['customer_id' => $customer->id]));

    $html = Livewire::test(ObjectModal::class, ['typ' => 'server', 'customer' => $customer])
        ->call('bearbeiten', 'server', $server->id)->html();

    expect($html)->toContain('id="form-name"')->toContain('id="ip-address"')->toContain('id="credential-login"');
    expectLabelsReachFields(labelDom($html));
});

test('the id of a select sits on the field one sees, not on the hidden one', function () {
    $this->withViewErrors([]);
    $single = labelDom(Blade::render('<x-input.select id="site" name="site"><option value="1">A</option></x-input.select>'));
    $multiple = labelDom(Blade::render('<x-input.mehrfachauswahl id="hosts" :optionen="[1 => \'A\']" wire:model="hosts" />'));

    expect($single->query('//*[@id="site"]')->length)->toBe(1)
        ->and($single->query('//button[@role="combobox"][@id="site"]')->length)->toBe(1)
        ->and($multiple->query('//*[@id="hosts"]')->length)->toBe(1)
        ->and($multiple->query('//button[@role="combobox"][@id="hosts"]')->length)->toBe(1);
});
