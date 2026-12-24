<?php

use Database\Seeders\BuildingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('static pages load successfully', function (string $uri) {
    $this->get($uri)->assertOk();
})->with(['/', '/gis', '/bio', '/assignment']);

test('assignment page links task 2 to the w02 form project', function () {
    $this->get('/assignment')
        ->assertOk()
        ->assertSee('http://127.0.0.1:8124/form', false);
});

test('assignment page links task 3 to the buildings page', function () {
    $this->get('/assignment')
        ->assertOk()
        ->assertSee('สร้างตาราง Building ด้วย Migration')
        ->assertSee(route('buildings'), false);
});

test('buildings page lists seeded buildings', function () {
    $this->seed(BuildingSeeder::class);

    $this->get('/buildings')
        ->assertOk()
        ->assertSee('อาคาร 4')
        ->assertSee('อาคาร 35');
});

test('building seeder can run more than once without duplicating rows', function () {
    $this->seed(BuildingSeeder::class);
    $this->seed(BuildingSeeder::class);

    $this->assertDatabaseCount('building', 2);
});
