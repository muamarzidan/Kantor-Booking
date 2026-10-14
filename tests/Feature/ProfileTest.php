<?php

use App\Models\User;

test('profile page is displayed', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/profile');

    $response->assertOk();
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $user->refresh();

    $this->assertSame('Test User', $user->name);
    $this->assertSame('test@example.com', $user->email);
    $this->assertNull($user->email_verified_at);
});

test('email verification status is unchanged when the email address is unchanged', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => $user->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $this->assertNotNull($user->refresh()->email_verified_at);
});

test('user can delete their account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete('/profile', [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
    $this->assertSoftDeleted($user);
});

test('correct password must be provided to delete account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('userDeletion', 'password')
        ->assertRedirect('/profile');

    $this->assertNotNull($user->fresh());
});

test('user cannot delete account if unreturned or active bookings exist', function () {
    $user = User::factory()->create();
    $asset = \App\Models\Asset::factory()->create();
    \App\Models\Booking::factory()->create([
        'user_id' => $user->id,
        'asset_id' => $asset->id,
        'status' => \App\Enums\BookingStatus::APPROVED,
    ]);

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasErrorsIn('userDeletion')
        ->assertRedirect('/profile');

    $this->assertAuthenticatedAs($user);
    $this->assertNotSoftDeleted($user);
});

test('user cannot bypass account deletion via json api when unreturned bookings exist', function () {
    $user = User::factory()->create();
    $asset = \App\Models\Asset::factory()->create();
    \App\Models\Booking::factory()->create([
        'user_id' => $user->id,
        'asset_id' => $asset->id,
        'status' => \App\Enums\BookingStatus::PENDING,
    ]);

    $response = $this
        ->actingAs($user)
        ->deleteJson('/profile', [
            'password' => 'password',
        ]);

    $response
        ->assertStatus(422)
        ->assertJson([
            'success' => false,
        ]);

    $this->assertAuthenticatedAs($user);
    $this->assertNotSoftDeleted($user);
});

test('eloquent observer prevents deleting user directly if active bookings exist', function () {
    $user = User::factory()->create();
    $asset = \App\Models\Asset::factory()->create();
    \App\Models\Booking::factory()->create([
        'user_id' => $user->id,
        'asset_id' => $asset->id,
        'status' => \App\Enums\BookingStatus::OVERDUE,
    ]);

    expect(fn () => $user->delete())
        ->toThrow(\Illuminate\Validation\ValidationException::class);

    $this->assertNotSoftDeleted($user);
});


