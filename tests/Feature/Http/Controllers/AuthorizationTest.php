<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    /**
     * Test route login.
     */
    public function test_route_login(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
    }

    /**
     * Test route login view.
     *  
     */
    public function test_route_login_view(): void
    {

        $response = $this->get(route('login'));

        $response->assertViewIs('user.login');
    }

    /**
     * Test route login guests.
     */
    public function test_route_login_guests(): void
    {

        $this->post(route('login'));

        $this->assertGuest();
    }

    /**
     * Test route authorization user invalid.
     */
    public function test_route_authorization_user_invalid(): void
    {

        $user = [
            'email' => 'ivan.com',
            'password' => '',
        ];

        $response = $this->post(route('authorization.user'), $user);

        $response->assertSessionHasErrors(['email', 'password']);
    }

    /**
     * Test route authorization user valid.
     */
    public function test_route_authorization_user_valid(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(2)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);

        User::factory()->adminRegistration()->create(
            [
                'email' => 'ivan@example.com',
                'password' => 'password123',
            ]
        );

        $user = [
            'email' => 'ivan@example.com',
            'password' => 'password123',
            'role_id' => '2',
            'registration_index' => '333'
        ];

        $response = $this->post(route('authorization.user'), $user);

        $response->assertValid();
    }

    /**
     * Test route authorization user authenticate session.
     */
    public function test_route_authorization_user_authenticate_session(): void
    {

        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(2)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);

        User::factory()->adminRegistration()->create(
            [
                'email' => 'ivan@example.com',
                'password' => 'password123',
            ]
        );

        $user = [
            'email' => 'ivan@example.com',
            'password' => 'password123',
            'role_id' => '2',
            'registration_index' => '333'
        ];

        $sessionId = Session::getId();

        $response = $this->post(route('authorization.user'), $user);

        $newSessionId = $response->getSession()->getId();

        $this->assertNotEquals($sessionId, $newSessionId);
    }

    /**
     * Test route authorization user authenticate.
     */
    public function test_route_authorization_user_authenticate(): void
    {

        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(2)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);

        $user = User::factory()->adminRegistration()->create(
            [
                'email' => 'ivan@example.com',
                'password' => 'password123',
            ]
        );

        $data = [
            'email' => 'ivan@example.com',
            'password' => 'password123',
            'role_id' => '2',
            'registration_index' => '333'
        ];

        $this->post(route('authorization.user'), $data);

        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test route authorization user authenticate remember.
     */
    public function test_route_authorization_user__authenticate_remember(): void
    {

        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(2)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);

        User::factory()->adminRegistration()->create(
            [
                'email' => 'ivan@example.com',
                'password' => 'password123',
            ]
        );

        $user = [
            'email' => 'ivan@example.com',
            'password' => 'password123',
            'remember' => 'on',
            'role_id' => '2',
            'registration_index' => '333'
        ];

        $response = $this->post(route('authorization.user'), $user);

        $response->assertCookie(Auth::getRecallerName());
    }

    /**
     * Test route authorization user authenticate redirect.
     */
    public function test_route_authorization_user_authenticate_redirect(): void
    {

        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(2)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);

        User::factory()->adminRegistration()->create(
            [
                'email' => 'ivan@example.com',
                'password' => 'password123',
            ]
        );

        $user = [
            'email' => 'ivan@example.com',
            'password' => 'password123',
            'role_id' => '2',
            'registration_index' => '333'
        ];

        $response = $this->post(route('authorization.user'), $user);

        $response->assertRedirect(route('user.dashboard'));
    }

    /**
     * Test route authorization user error message.
     */
    public function test_route_authorization_user_error_message(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(2)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);

        User::factory()->adminRegistration()->create(
            [
                'email' => 'ivan@example.com',
                'password' => 'password123',
            ]
        );

        $user = [
            'email' => 'ivan@exampl.com',
            'password' => 'password12',
            'role_id' => '2',
            'registration_index' => '444'
        ];

        $response = $this->post(route('authorization.user'), $user);

        $response->assertSessionHasErrors(['error' => 'Указанные учетные данные не соответствуют.']);
    }

    /**
     * Test route authorization user invalid attempt.
     */
    public function test_route_authorization_user_invalid_attempt(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(2)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);

        User::factory()->adminRegistration()->create(
            [
                'email' => 'ivan@example.com',
                'password' => 'password123',
            ]
        );

        $user = [
            'email' => 'ivan@exampl.com',
            'password' => 'password12',
            'role_id' => '2',
            'registration_index' => '444'
        ];

        $response = $this->from(route('login'))
            ->post(route('authorization.user'), $user);

        $response->assertRedirect(route('login'));
    }

    /**
     * Test route authorization user guests.
     */
    public function test_route_authorization_user_guests(): void
    {

        $data = [
            'email' => 'ivan@exampl.com',
            'password' => 'password12',
        ];

        $this->post(route('authorization.user'), $data);

        $this->assertGuest();
    }

    /**
     * Test route authorization user throttle.
     *  
     */
    public function test_route_authorization_user_throttle(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(2)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);

        User::factory()->adminRegistration()->create(
            [
                'email' => 'ivan@example.com',
                'password' => 'password123',
            ]
        );

        $user = [
            'email' => 'ivan@exampl.com',
            'password' => 'password123',
            'role_id' => '2',
            'registration_index' => '333'
        ];

        $response1 = $this->from(route('login'))
            ->post(route('authorization.user'), $user);

        $response1->assertRedirect(route('login'));

        $response2 = $this->from(route('login'))
            ->post(route('authorization.user'), $user);

        $response2->assertRedirect(route('login'));

        $response3 = $this->from(route('login'))
            ->post(route('authorization.user'), $user);

        $response3->assertStatus(429);

        $this->travel(61)->seconds();

        $response2 = $this->from(route('login'))
            ->post(route('authorization.user'), $user);

        $response2->assertRedirect(route('login'));
    }

    /**
     * Test route logout.
     */
    public function test_route_logout(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(2)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);

        $user = User::factory()->adminRegistration()->create(
            [
                'email' => 'ivan@example.com',
                'password' => 'password123',
            ]
        );

        $this->actingAs($user)->get('/logout');

        $this->assertGuest();
    }

    /**
     * Test route logout session invalidate.
     */
    public function test_route_logout_session_invalidate(): void
    {

        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(2)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);

        $user = User::factory()->adminRegistration()->create(
            [
                'email' => 'ivan@example.com',
                'password' => 'password123',
            ]
        );

        $this->withSession(['user_key' => 'secret_value']);

        $response = $this->actingAs($user)->get('/logout');

        $response->assertSessionMissing('user_key');
    }

    /**
     * Test route logout session regenerate token.
     */
    public function test_route_logout_session_regenerate_token(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(2)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);

        $user = User::factory()->adminRegistration()->create(
            [
                'email' => 'ivan@example.com',
                'password' => 'password123',
            ]
        );

        Session::put('_token', 'initial-token-value');

        $oldToken = Session::get('_token');

        $this->actingAs($user)->get('/logout');

        $newToken = Session::get('_token');

        $this->assertNotEquals($oldToken, $newToken);
    }

    /**
     * Test route logout redirect.
     */
    public function test_route_logout_redirect(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(2)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);

        $user = User::factory()->adminRegistration()->create(
            [
                'email' => 'ivan@example.com',
                'password' => 'password123',
            ]
        );

        $response = $this->actingAs($user)->get('/logout');

        $response->assertRedirect(route('login'));
    }

    /**
     * Test route logout middleware auth.
     */
    public function test_route_logout_middleware_auth(): void
    {

        $response = $this->get('/logout');

        $response->assertRedirect(route('login'));
    }
}
