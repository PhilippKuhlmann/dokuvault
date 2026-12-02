<?php

/*
 * One scheme for role ids in tests (see systemRole() in tests/Pest.php):
 * system roles through systemRole(), every other role through
 * Role::factory() without an id. A hand-picked id could meet the counter of
 * the factory; an id left to the database could become 1, the administrator.
 */
test('no test picks a role id by hand', function () {
    $offenders = [];

    foreach (glob(base_path('tests/{,*/}*.php'), GLOB_BRACE) as $file) {
        if (str_ends_with($file, 'Pest.php') || str_ends_with($file, 'RoleIdSchemeTest.php')) {
            continue;
        }

        $code = file_get_contents($file);

        // An id in the attributes of a new role ...
        if (preg_match_all('/Role::(?:factory\(\)(?:->\w+\([^)]*\))*->create|create|forceCreate|firstOrCreate|updateOrCreate|insert)\(\s*\[[^\]]*\'id\'\s*=>/s', $code)
            // ... or a role saved without the factory, whose id the database picks.
            || preg_match('/(?<!Directory)(?<!Group)Role::(?:create|forceCreate|insert)\(/', $code)) {
            $offenders[] = basename($file);
        }
    }

    expect($offenders)->toBe([]);
});
