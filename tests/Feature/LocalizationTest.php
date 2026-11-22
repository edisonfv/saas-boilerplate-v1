<?php

test('Spanish is the default language, including validation messages', function () {
    $this->get(route('central.login'))
        ->assertInertia(fn ($page) => $page
            ->where('locale', 'es')
            ->where('locales', ['es', 'en']));

    $this->post(route('central.login'), [])
        ->assertSessionHasErrors(['email' => 'El campo email es obligatorio.']);
});

test('the locale cookie switches the UI to English and shares its translations', function () {
    $this->withUnencryptedCookie('locale', 'en')
        ->get(route('central.login'))
        ->assertInertia(fn ($page) => $page
            ->where('locale', 'en')
            ->where('translations.Usuarios', 'Users'));

    $this->withUnencryptedCookie('locale', 'en')
        ->post(route('central.login'), [])
        ->assertSessionHasErrors(['email' => 'The email field is required.']);
});

test('the browser language does not override the Spanish default', function () {
    $this->withHeader('Accept-Language', 'en-US,en;q=0.9')
        ->get(route('central.login'))
        ->assertInertia(fn ($page) => $page->where('locale', 'es'));
});

test('an unsupported locale falls back to Spanish', function () {
    $this->withUnencryptedCookie('locale', 'fr')
        ->withHeader('Accept-Language', 'fr-FR')
        ->get(route('central.login'))
        ->assertInertia(fn ($page) => $page->where('locale', 'es'));
});
