<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Liberu\Cms\Core\Tests\TestCase;

pest()->extend(TestCase::class)->beforeEach(function (): void {
    Schema::create('teams', function (Blueprint $table): void {
        $table->id();
    });
    $this->artisan('migrate')->assertSuccessful();
})->in('Feature');
