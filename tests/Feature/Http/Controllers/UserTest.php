<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class UserTest extends TestCase
{
    /**
     * Test route home.
     */
    public function test_route_home(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
    }

    /**
     * Test route users middleware auth.
     */
    public function test_route_users_middleware_auth(): void
    {

        $response = $this->get(route('users'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test route users middleware verified.
     */
    public function test_route_users_middleware_verified(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(3)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);
        User::factory()->adminRegistration()->create(
            [
                'name' => 'Иван',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );
        $user = User::factory()->unverified()->create(
            [
                'name' => 'Петя',
                'role_id' => 1,
                'registration_index' => 333,
                'is_active' => true,
            ]
        );
        $response = $this->actingAs($user)->get(route('users'));

        $response->assertRedirect(route('verification.notice'));
    }

    /**
     * Test route users middleware can:admin-panel.
     */
    public function test_route_users_middleware_can_admin_panel(): void
    {

        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(3)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);
        User::factory()->adminRegistration()->create(
            [
                'name' => 'Иван',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );
        $user = User::factory()->verified()->create(
            [
                'name' => 'Петя',
                'role_id' => 1,
                'registration_index' => 333,
            ]
        );

        $response = $this->actingAs($user)->get(route('users'));

        $response->assertForbidden();
    }

    /**
     * Test route users.
     */
    public function test_route_users(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(3)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);
        $admin = User::factory()->adminRegistration()->create(
            [
                'name' => 'Иван',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );
        $response = $this->actingAs($admin)->get(route('users'));

        $response->assertOk();
    }

    /**
     * Test route users view.
     *  
     */
    public function test_route_users_view(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(3)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);
        $admin = User::factory()->adminRegistration()->create(
            [
                'name' => 'Иван',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );

        $response = $this->actingAs($admin)->get(route('users'));

        $response->assertViewIs('user.index');
    }

    /**
     * Test route users view gate one-admin-panel.
     *  
     */
    public function test_route_users_view_gate_one_admin_panel(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(3)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);
        $admin = User::factory()->adminRegistration()->create(
            [
                'name' => 'Иван',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );
        $user1 = User::factory()->verified()->create(
            [
                'name' => 'Петя',
                'role_id' => 1,
                'registration_index' => 333,
            ]
        );
        $user2 = User::factory()->verified()->create(
            [
                'name' => 'Вася',
                'role_id' => 1,
                'registration_index' => 444,
            ]
        );

        Gate::define('one-admin-panel', fn() => true);
        Gate::define('boss-panel', fn() => false);

        $response = $this->actingAs($admin)->get(route('users'));

        $response->assertViewHas(
            'users',
            function ($users)
            use ($admin, $user1, $user2) {
                return $users->contains($admin)
                    && $users->contains($user1)
                    && !$users->contains($user2);
            }
        );
    }
    /**
     * Test route users view gate boss-panel.
     *  
     */
    public function test_route_users_view_gate_boss_panel(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(3)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);
        $boss = User::factory()->adminRegistration()->create(
            [
                'name' => 'Иван',
                'role_id' => 3,
                'registration_index' => 121,
            ]
        );
        $admin = User::factory()->verified()->create(
            [
                'name' => 'Вася',
                'role_id' => 2,
                'registration_index' => 444,
            ]
        );

        $user1 = User::factory()->verified()->create(
            [
                'name' => 'Петя',
                'role_id' => 1,
                'registration_index' => 444,
            ]
        );
        $admin2 = User::factory()->verified()->create(
            [
                'name' => 'Вася',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );

        Gate::define('one-admin-panel', fn() => false);
        Gate::define('boss-panel', fn() => true);

        $response = $this->actingAs($boss)->get(route('users'));

        $response->assertViewHas(
            'users',
            function ($users)
            use ($boss, $admin, $user1, $admin2) {
                return !$users->contains($boss)
                    && $users->contains($admin)
                    && $users->contains($user1)
                    && $users->contains($admin2);
            }
        );
    }

    /**
     * Test route home view.
     *  
     */
    public function test_route_home_view(): void
    {

        $response = $this->get(route('home'));

        $response->assertViewIs('welcome');
    }

    /**
     * Test route register.
     */
    public function test_route_register(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
    }

    /**
     * Test route register view.
     *  
     */
    public function test_route_register_view(): void
    {

        $response = $this->get(route('register'));

        $response->assertViewIs('user.create');
    }

    /**
     * Test route user guests.
     */
    public function test_route_user_guests(): void
    {

        $this->post(route('user.store'));

        $this->assertGuest();
    }

    /**
     * Test route user store invalid.
     */
    public function test_route_user_store_invalid(): void
    {

        $user = [
            'name' => '',
            'email' => 'ivan.com',
            'password' => 'pass',
            'password_confirmation' => 'password123',
            'role_id' => '1',
            'registration_index' => '',
        ];

        $response = $this->post(route('user.store'), $user);

        $response->assertSessionHasErrors(['name', 'email', 'password']);
    }

    /**
     * Test route user store valid.
     */
    public function test_route_user_store_valid(): void
    {

        $user = [
            'name' => 'Иван',
            'email' => 'ivan@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role_id' => '2',
            'registration_index' => 'password123',
        ];

        $response = $this->post(route('user.store'), $user);

        $response->assertValid();
    }

    /**
     * Test route user store creates.
     */
    public function test_route_user_store_creates(): void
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
        /*User::factory()->adminRegistration()->create(
            [
                'name' => 'Иван',
                'email' => 'ivan@example.com',
                'password' => 'password123',
            ]
        );*/
        $user = [
            'name' => 'Иван',
            'email' => 'ivan@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role_id' => '2',
            'registration_index' => '333',
        ];

        $this->post(route('user.store'), $user);

        $this->assertDatabaseHas('users', [
            'email' => 'ivan@example.com',
            'name' => 'Иван',
        ]);
    }

    /**
     * Test route user store event.
     */
    public function test_route_user_store_event(): void
    {
        Event::fake();

        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(2)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);

        $user = [
            'name' => 'Иван',
            'email' => 'ivan@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role_id' => '2',
            'registration_index' => '333',
        ];

        $this->post(route('user.store'), $user);

        Event::assertDispatched(Registered::class);
    }

    /**
     * Test route user store auth.
     */
    public function test_route_user_store_auth(): void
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

        $user = [
            'name' => 'Иван',
            'email' => 'ivan@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role_id' => '2',
            'registration_index' => '333',
        ];

        $this->post(route('user.store'), $user);

        $user = User::where('email', 'ivan@example.com')->first();

        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test route register user store.
     */
    public function test_route_register_user_store(): void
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

        $user = [
            'name' => 'Иван',
            'email' => 'ivan@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role_id' => '2',
            'registration_index' => '333',
        ];

        $response = $this->post(route('user.store'), $user);

        $response->assertRedirect(route('verification.notice'));
    }

    /**
     * Test route user.dashboard middleware auth.
     */
    public function test_route_user_dashboard_middleware_auth(): void
    {

        $response = $this->get(route('user.dashboard'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test route user.dashboard middleware verified.
     */
    public function test_route_user_dashboard_middleware_verified(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(3)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);
        User::factory()->adminRegistration()->create(
            [
                'name' => 'Иван',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );
        $user = User::factory()->unverified()->create(
            [
                'name' => 'Петя',
                'role_id' => 1,
                'registration_index' => 333,
                'is_active' => true,
            ]
        );
        $response = $this->actingAs($user)->get(route('user.dashboard'));

        $response->assertRedirect(route('verification.notice'));
    }

    /**
     * Test route user.dashboard middleware active.
     */
    public function test_route_user_dashboard_middleware_active(): void
    {

        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(3)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);
        User::factory()->adminRegistration()->create(
            [
                'name' => 'Иван',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );
        $user = User::factory()->userRegistrationFalse()->create(
            [
                'name' => 'Петя',
                'role_id' => 1,
                'registration_index' => 333,
            ]
        );

        $response = $this->actingAs($user)->get(route('user.dashboard'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test route user.dashboard.
     */
    public function test_route_user_dashboard(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(3)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);
        $admin = User::factory()->adminRegistration()->create(
            [
                'name' => 'Иван',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );
        $response = $this->actingAs($admin)->get(route('user.dashboard'));

        $response->assertOk();
    }

    /**
     * Test route user.dashboard view.
     *  
     */
    public function test_route_user_dashboard_view(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(3)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);
        $admin = User::factory()->adminRegistration()->create(
            [
                'name' => 'Иван',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );

        $response = $this->actingAs($admin)->get(route('user.dashboard'));

        $response->assertViewIs('user.dashboard');
    }

    /**
     * Test route user.dashboard view has.
     *  
     */
    public function test_route_user_dashboard_view_has(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(3)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);
        $user = User::factory()->adminRegistration()->create(
            [
                'name' => 'Иван',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );

        $response = $this->actingAs($user)->get(route('user.dashboard'));

        $response->assertViewHas('user', $user);
    }

    /**
     * Test route user.edit middleware auth.
     */
    public function test_route_user_edit_middleware_auth(): void
    {
        $user = [
            'name' => 'Иван',
            'email' => 'ivan@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role_id' => '2',
            'registration_index' => '333',
        ];
        $response = $this->get(route('user.edit', $user));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test route user.edit middleware verified.
     */
    public function test_route_user_edit_middleware_verified(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(3)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);
        User::factory()->adminRegistration()->create(
            [
                'name' => 'Иван',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );
        $user = User::factory()->unverified()->create(
            [
                'name' => 'Петя',
                'role_id' => 1,
                'registration_index' => 333,
                'is_active' => true,
            ]
        );
        $response = $this->actingAs($user)->get(route('user.edit', ['user' => $user]));

        $response->assertRedirect(route('verification.notice'));
    }

    /**
     * Test route user.edit middleware active.
     */
    public function test_route_user_edit_middleware_active(): void
    {

        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(3)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);
        User::factory()->adminRegistration()->create(
            [
                'name' => 'Иван',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );
        $user = User::factory()->userRegistrationFalse()->create(
            [
                'name' => 'Петя',
                'role_id' => 1,
                'registration_index' => 333,
            ]
        );

        $response = $this->actingAs($user)->get(route('user.edit', ['user' => $user]));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test route user.edit.
     */
    public function test_route_user_edit(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(3)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);
        $user = User::factory()->adminRegistration()->create(
            [
                'name' => 'Иван',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );
        $response = $this->actingAs($user)->get(route('user.edit', ['user' => $user]));

        $response->assertOk();
    }

    /**
     * Test route user.edit view.
     *  
     */
    public function test_route_user_edit_view(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        $roles = Role::factory()
            ->count(3)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);
        $user = User::factory()->adminRegistration()->create(
            [
                'name' => 'Иван',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );

        $response = $this->actingAs($user)->get(route('user.edit', ['user' => $user]));

        $response->assertViewIs('user.edit');
    }

    /**
     * Test route user.edit view has user.
     *  
     */
    public function test_route_user_edit_view_has_user(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        Role::factory()
            ->count(3)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);
        $user = User::factory()->adminRegistration()->create(
            [
                'name' => 'Иван',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );

        $response = $this->actingAs($user)->get(route('user.edit', ['user' => $user]));

        $response->assertViewHas('user', $user);
    }

    /**
     * Test route user.edit view has role.
     *  
     */
    public function test_route_user_edit_view_has_role(): void
    {
        Schema::withoutForeignKeyConstraints(function () {
            DB::table('roles')->truncate();
        });

        $roles = Role::factory()
            ->count(3)
            ->nameRole()
            ->create(fn() => [
                'name' => fake()->firstName(),
            ]);
        $user = User::factory()->adminRegistration()->create(
            [
                'name' => 'Иван',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );

        $response = $this->actingAs($user)->get(route('user.edit', ['user' => $user]));

        $response->assertViewHas('roles', $roles);
    }
}
