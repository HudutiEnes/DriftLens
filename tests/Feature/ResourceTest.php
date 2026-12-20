<?php

use App\Models\Resource;
use App\Models\User;

/*
 * Valid payload for store/update. Every value satisfies ResourceRequest.
 */
function resourcePayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'test-node',
        'description' => 'Test resource',
        'provider' => 'aws',
        'region' => 'us-east-1',
        'os' => 'Ubuntu 24.04 LTS',
        'cpu_cores' => 2,
        'memory_mb' => 4096,
        'storage_gb' => 50,
        'type' => 'vm',
        'status' => 'running',
    ], $overrides);
}

/*
|--------------------------------------------------------------------------
| Guests
|--------------------------------------------------------------------------
*/

it('redirects guests to login on every resources route', function (string $method, string $uri) {
    $this->call($method, $uri)->assertRedirect(route('login'));
})->with([
    ['GET', '/resources'],
    ['GET', '/resources/create'],
    ['POST', '/resources'],
    ['GET', '/resources/1'],
    ['GET', '/resources/1/edit'],
    ['PUT', '/resources/1'],
    ['DELETE', '/resources/1'],
]);

/*
|--------------------------------------------------------------------------
| Index
|--------------------------------------------------------------------------
*/

test('index shows only the authenticated user\'s resources', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    Resource::factory()->for($user)->create(['name' => 'mine-node']);
    Resource::factory()->for($other)->create(['name' => 'theirs-node']);

    $this->actingAs($user)->get(route('resources.index'))
        ->assertOk()
        ->assertSee('mine-node')
        ->assertDontSee('theirs-node');
});

it('filters the index by a single column', function (string $column, string $value) {
    $user = User::factory()->create();

    Resource::factory()->for($user)->create(['provider' => 'aws', 'type' => 'vm', 'status' => 'running']);
    Resource::factory()->for($user)->create(['provider' => 'gcp', 'type' => 'storage', 'status' => 'stopped']);

    $resources = $this->actingAs($user)
        ->get(route('resources.index', [$column => $value]))
        ->assertOk()
        ->viewData('resources');

    expect($resources->count())->toBe(1)
        ->and($resources->first()->{$column})->toBe($value);
})->with([
    'provider' => ['provider', 'aws'],
    'type' => ['type', 'vm'],
    'status' => ['status', 'running'],
]);

test('index filters combine', function () {
    $user = User::factory()->create();

    Resource::factory()->for($user)->create(['provider' => 'aws', 'status' => 'running']);
    Resource::factory()->for($user)->create(['provider' => 'aws', 'status' => 'stopped']);
    Resource::factory()->for($user)->create(['provider' => 'gcp', 'status' => 'running']);

    $resources = $this->actingAs($user)
        ->get(route('resources.index', ['provider' => 'aws', 'status' => 'running']))
        ->assertOk()
        ->viewData('resources');

    expect($resources->count())->toBe(1);
});

test('index searches by name', function () {
    $user = User::factory()->create();

    Resource::factory()->for($user)->create(['name' => 'web-prod-01']);
    Resource::factory()->for($user)->create(['name' => 'db-staging']);

    $resources = $this->actingAs($user)
        ->get(route('resources.index', ['search' => 'prod']))
        ->assertOk()
        ->viewData('resources');

    expect($resources->count())->toBe(1)
        ->and($resources->first()->name)->toBe('web-prod-01');
});

it('paginates 15 per page and keeps filters in page links', function () {
    $user = User::factory()->create();
    Resource::factory()->count(20)->for($user)->create(['provider' => 'aws']);

    $resources = $this->actingAs($user)
        ->get(route('resources.index', ['provider' => 'aws']))
        ->assertOk()
        ->viewData('resources');

    expect($resources->count())->toBe(15)
        ->and($resources->total())->toBe(20)
        ->and($resources->lastPage())->toBe(2)
        ->and($resources->nextPageUrl())->toContain('provider=aws');
});

test('index stats count all rows, not just the current page', function () {
    $user = User::factory()->create();
    Resource::factory()->count(20)->for($user)->create();
    Resource::factory()->count(3)->stopped()->for($user)->create();

    $stats = $this->actingAs($user)->get(route('resources.index'))
        ->assertOk()
        ->viewData('stats');

    expect($stats['total'])->toBe(23)
        ->and($stats['running'])->toBe(20);
});

test('index shows the empty state when the user has no resources', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('resources.index'))
        ->assertOk()
        ->assertSee('No resources registered yet');
});

test('index shows the no-results state when filters match nothing', function () {
    $user = User::factory()->create();
    Resource::factory()->for($user)->create(['provider' => 'aws']);

    $this->actingAs($user)->get(route('resources.index', ['provider' => 'ibm']))
        ->assertOk()
        ->assertSee('No resources match these filters')
        ->assertDontSee('No resources registered yet');
});

/*
|--------------------------------------------------------------------------
| Store
|--------------------------------------------------------------------------
*/

test('store creates a resource owned by the authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('resources.store'), resourcePayload(['name' => 'new-node']))
        ->assertRedirect(route('resources.index'));

    $this->assertDatabaseHas('resources', [
        'name' => 'new-node',
        'user_id' => $user->id,
    ]);
});

test('store ignores a submitted user_id', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    $this->actingAs($user)->post(route('resources.store'), resourcePayload([
        'name' => 'sneaky-node',
        'user_id' => $other->id,
    ]))->assertRedirect(route('resources.index'));

    $this->assertDatabaseHas('resources', ['name' => 'sneaky-node', 'user_id' => $user->id]);
    $this->assertDatabaseCount('resources', 1);
});

test('store description is optional', function () {
    $user = User::factory()->create();

    $payload = resourcePayload(['name' => 'no-description']);
    unset($payload['description']);

    $this->actingAs($user)->post(route('resources.store'), $payload)
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('resources.index'));

    $this->assertDatabaseHas('resources', [
        'name' => 'no-description',
        'user_id' => $user->id,
        'description' => null,
    ]);
});

test('store rejects an empty payload and names every required field', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('resources.store'), [])
        ->assertSessionHasErrors([
            'name', 'provider', 'region', 'os', 'cpu_cores',
            'memory_mb', 'storage_gb', 'type', 'status',
        ]);

    $this->assertDatabaseCount('resources', 0);
});

it('rejects invalid values', function (string $field, mixed $value) {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('resources.store'), resourcePayload([$field => $value]))
        ->assertSessionHasErrors($field);

    $this->assertDatabaseCount('resources', 0);
})->with([
    'provider not in list' => ['provider', 'invalid_provider'],
    'type not in list' => ['type', 'invalid_type'],
    'status not in list' => ['status', 'invalid_status'],
    'cpu_cores not an integer' => ['cpu_cores', 'not-an-integer'],
    'cpu_cores below min' => ['cpu_cores', 0],
    'cpu_cores above max' => ['cpu_cores', 129],
    'memory_mb below min' => ['memory_mb', 0],
    'memory_mb above max' => ['memory_mb', 1048577],
    'storage_gb below min' => ['storage_gb', 0],
    'storage_gb above max' => ['storage_gb', 65537],
]);

it('accepts values exactly at the limits', function (string $field, int $value) {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('resources.store'), resourcePayload([$field => $value]))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('resources.index'));

    $this->assertDatabaseCount('resources', 1);
})->with([
    'cpu_cores min' => ['cpu_cores', 1],
    'cpu_cores max' => ['cpu_cores', 128],
    'memory_mb min' => ['memory_mb', 1],
    'memory_mb max' => ['memory_mb', 1048576],
    'storage_gb min' => ['storage_gb', 1],
    'storage_gb max' => ['storage_gb', 65536],
]);

/*
|--------------------------------------------------------------------------
| Show
|--------------------------------------------------------------------------
*/

test('show works for the owner', function () {
    $user = User::factory()->create();
    $resource = Resource::factory()->for($user)->create();

    $this->actingAs($user)->get(route('resources.show', $resource))
        ->assertOk()
        ->assertViewIs('resources.show')
        ->assertViewHas('resource', fn ($r) => $r->is($resource))
        ->assertSee($resource->name);
});

test('show returns 404 for a different user', function () {
    $user = User::factory()->create();
    $resource = Resource::factory()->for(User::factory()->create())->create();

    $this->actingAs($user)->get(route('resources.show', $resource))
        ->assertNotFound();
});

/*
|--------------------------------------------------------------------------
| Edit
|--------------------------------------------------------------------------
*/

test('edit works for the owner', function () {
    $user = User::factory()->create();
    $resource = Resource::factory()->for($user)->create();

    $this->actingAs($user)->get(route('resources.edit', $resource))
        ->assertOk()
        ->assertViewIs('resources.edit')
        ->assertViewHas('resource', fn ($r) => $r->is($resource));
});

test('edit returns 404 for a different user', function () {
    $user = User::factory()->create();
    $resource = Resource::factory()->for(User::factory()->create())->create();

    $this->actingAs($user)->get(route('resources.edit', $resource))
        ->assertNotFound();
});

/*
|--------------------------------------------------------------------------
| Update
|--------------------------------------------------------------------------
*/

test('update changes the resource for its owner', function () {
    $user = User::factory()->create();
    $resource = Resource::factory()->for($user)->create(['name' => 'old-name']);

    $this->actingAs($user)
        ->put(route('resources.update', $resource), resourcePayload(['name' => 'new-name']))
        ->assertRedirect(route('resources.index'));

    $this->assertDatabaseHas('resources', ['id' => $resource->id, 'name' => 'new-name']);
});

test('update validates the same rules as store', function () {
    $user = User::factory()->create();
    $resource = Resource::factory()->for($user)->create(['name' => 'keep-me']);

    $this->actingAs($user)->put(route('resources.update', $resource), [])
        ->assertSessionHasErrors([
            'name', 'provider', 'region', 'os', 'cpu_cores',
            'memory_mb', 'storage_gb', 'type', 'status',
        ]);

    $this->assertDatabaseHas('resources', ['id' => $resource->id, 'name' => 'keep-me']);
});

test('update returns 404 for a different user and changes nothing', function () {
    $user = User::factory()->create();
    $resource = Resource::factory()->for(User::factory()->create())->create(['name' => 'untouched']);

    $this->actingAs($user)
        ->put(route('resources.update', $resource), resourcePayload(['name' => 'hijacked']))
        ->assertNotFound();

    $this->assertDatabaseHas('resources', ['id' => $resource->id, 'name' => 'untouched']);
});

/*
|--------------------------------------------------------------------------
| Destroy
|--------------------------------------------------------------------------
*/

test('destroy removes the row for its owner', function () {
    $user = User::factory()->create();
    $resource = Resource::factory()->for($user)->create();

    $this->actingAs($user)->delete(route('resources.destroy', $resource))
        ->assertRedirect(route('resources.index'));

    $this->assertDatabaseMissing('resources', ['id' => $resource->id]);
});

test('destroy returns 404 for a different user and keeps the row', function () {
    $user = User::factory()->create();
    $resource = Resource::factory()->for(User::factory()->create())->create();

    $this->actingAs($user)->delete(route('resources.destroy', $resource))
        ->assertNotFound();

    $this->assertDatabaseHas('resources', ['id' => $resource->id]);
});
