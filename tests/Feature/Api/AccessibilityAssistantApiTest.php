<?php

declare(strict_types=1);

use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

it('analyzes content through the accessibility assistant API', function (): void {
    Sanctum::actingAs(Team::factory()->create(), ['content:read'], 'sanctum');

    $this->postJson('/api/v1/cms/accessibility-assistant/analyze', ['html' => '<img src="hero.jpg">'])
        ->assertOk()
        ->assertJsonPath('data.findings.0.code', 'image-alt');
});
