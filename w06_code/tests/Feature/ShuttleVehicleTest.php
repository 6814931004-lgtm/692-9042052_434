<?php

use App\Models\ShuttleVehicle;
use Database\Seeders\ShuttleVehicleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(ShuttleVehicleSeeder::class);
    $this->validData = [
        'code' => 'BUS-04',
        'size' => 25,
        'active_status' => 'hold',
        'current_lat' => '12.6650000',
        'current_long' => '102.1050000',
    ];
});

test('index lists vehicles with add, edit and delete controls', function () {
    $vehicle = ShuttleVehicle::firstWhere('code', 'BUS-01');

    $this->get(route('shuttle-vehicles.index'))
        ->assertOk()
        ->assertSee('BUS-01')
        ->assertSee(route('shuttle-vehicles.create'), false)
        ->assertSee(route('shuttle-vehicles.edit', $vehicle), false)
        ->assertSee('name="_method" value="DELETE"', false);
});

test('a vehicle can be added', function () {
    $this->get(route('shuttle-vehicles.create'))->assertOk();

    $this->post(route('shuttle-vehicles.store'), $this->validData)
        ->assertRedirect(route('shuttle-vehicles.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseCount('shuttle_vehicle', 4);
    $this->assertDatabaseHas('shuttle_vehicle', ['code' => 'BUS-04', 'size' => 25, 'active_status' => 'hold']);
});

test('a vehicle can be edited while keeping its own code', function () {
    $vehicle = ShuttleVehicle::firstWhere('code', 'BUS-01');

    $this->get(route('shuttle-vehicles.edit', $vehicle))
        ->assertOk()
        ->assertSee('value="BUS-01"', false)
        ->assertSee('value="12.6629916"', false);

    $this->put(route('shuttle-vehicles.update', $vehicle), [...$this->validData, 'code' => 'BUS-01'])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('shuttle-vehicles.index'));

    $this->assertDatabaseCount('shuttle_vehicle', 3);
    $this->assertDatabaseHas('shuttle_vehicle', ['id' => $vehicle->id, 'code' => 'BUS-01', 'size' => 25]);
});

test('only the chosen vehicle is deleted', function () {
    $vehicle = ShuttleVehicle::firstWhere('code', 'BUS-02');

    $this->delete(route('shuttle-vehicles.destroy', $vehicle))
        ->assertRedirect(route('shuttle-vehicles.index'));

    $this->assertModelMissing($vehicle);
    $this->assertDatabaseCount('shuttle_vehicle', 2);
});

test('invalid data is rejected', function (string $field, mixed $value) {
    $this->post(route('shuttle-vehicles.store'), [...$this->validData, $field => $value])
        ->assertSessionHasErrors($field);

    $this->assertDatabaseCount('shuttle_vehicle', 3);
})->with([
    'missing code' => ['code', ''],
    'duplicate code' => ['code', 'BUS-01'],
    'zero seats' => ['size', 0],
    'non-integer seats' => ['size', 'abc'],
    'unknown status' => ['active_status', 'flying'],
    'latitude out of range' => ['current_lat', 91],
    'longitude out of range' => ['current_long', 181],
]);

test('a vehicle cannot take another vehicle\'s code', function () {
    $vehicle = ShuttleVehicle::firstWhere('code', 'BUS-01');

    $this->put(route('shuttle-vehicles.update', $vehicle), [...$this->validData, 'code' => 'BUS-02'])
        ->assertSessionHasErrors('code');

    expect($vehicle->fresh()->code)->toBe('BUS-01');
});

test('editing a vehicle that does not exist returns 404', function () {
    $this->get('/shuttle-vehicles/9999/edit')->assertNotFound();
});
