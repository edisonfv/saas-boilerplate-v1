<?php

use SaasCore\Models\Tenant;

afterEach(function () {
    tenancy()->end();
});

test('the central console only answers on central domains', function () {
    $tenant = Tenant::create(['id' => 'tenant-'.uniqid(), 'company_name' => 'Acme S.A.']);
    $domain = $tenant->id.'.central-domain-test.local';
    $tenant->createDomain($domain);

    $this->get("http://{$domain}/central/login")->assertNotFound();
    $this->get("http://{$domain}/central/forgot-password")->assertNotFound();
    $this->post("http://{$domain}/central/forgot-password", ['email' => 'owner@acme.test'])->assertNotFound();

    // route() would reuse the tenant host of the previous request.
    $this->get('http://'.config('tenancy.central_domains.0').'/central/login')->assertOk();
});

test('the home page of a tenant domain leads to the tenant login', function () {
    $tenant = Tenant::create(['id' => 'tenant-'.uniqid(), 'company_name' => 'Acme S.A.']);
    $domain = $tenant->id.'.central-domain-test.local';
    $tenant->createDomain($domain);

    $this->get("http://{$domain}/")->assertRedirect("http://{$domain}/login");
    $this->get("http://{$domain}/login")->assertOk();

    $this->get('http://'.config('tenancy.central_domains.0').'/')->assertOk();
});

test('robots.txt and sitemap.xml keep private areas out of search engines', function () {
    $tenant = Tenant::create(['id' => 'tenant-'.uniqid(), 'company_name' => 'Acme S.A.']);
    $domain = $tenant->id.'.central-domain-test.local';
    $tenant->createDomain($domain);
    $central = config('tenancy.central_domains.0');

    $this->get("http://{$domain}/robots.txt")
        ->assertOk()
        ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
        ->assertSee('Disallow: /');
    $this->get("http://{$domain}/sitemap.xml")->assertOk()->assertDontSee('<loc>', false);

    $this->get("http://{$central}/robots.txt")
        ->assertSee('Disallow: /central')
        ->assertSee("Sitemap: http://{$central}/sitemap.xml");
    $this->get("http://{$central}/sitemap.xml")->assertSee("<loc>http://{$central}</loc>", false);
});
