<?php

use Illuminate\Support\Facades\File;
use SaasCore\SaasCore;

test('core pages are served from the package', function () {
    expect(SaasCore::pageEntry('General/Auth/Login'))
        ->toBe('vendor/edisonfv/saas-core/resources/js/pages/General/Auth/Login.vue');
});

test('a project page with the same name overrides the core page', function () {
    $override = resource_path('js/pages/General/Auth/Login.vue');
    File::ensureDirectoryExists(dirname($override));
    File::put($override, '<template><div /></template>');

    try {
        expect(SaasCore::pageEntry('General/Auth/Login'))->toBe('resources/js/pages/General/Auth/Login.vue');
    } finally {
        File::deleteDirectory(resource_path('js/pages/General'));
    }
});
