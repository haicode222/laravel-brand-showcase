<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ApiDocumentationTest extends TestCase
{
    public function test_swagger_ui_page_renders_and_openapi_specification_exists(): void
    {
        $this->get(route('docs.api'))
            ->assertOk()
            ->assertSee('HVL99 Brand Showcase — RESTful API v1')
            ->assertSee('SwaggerUIBundle', false)
            ->assertSee('openapi.yaml', false);

        $specPath = public_path('docs/openapi.yaml');
        $this->assertFileExists($specPath);

        $specContents = File::get($specPath);
        $this->assertStringContainsString('openapi: 3.0.3', $specContents);
        $this->assertStringContainsString('/admin/access/users:', $specContents);
    }
}
