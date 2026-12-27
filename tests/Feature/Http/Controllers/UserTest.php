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
     * Test route user store guests.
     */
    public function test_route_user_store_guests(): void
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

        $response->assertSessionHasErrors(['name', 'email', 'password', 'registration_index']);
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
     * Test route user store user non existent index.
     */
    public function test_route_user_store_valid_non_existent_index(): void
    {

        $user = [
            'name' => 'Иван',
            'email' => 'ivan@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role_id' => '1',
            'registration_index' => 'password123',
        ];

        $response = $this->post(route('user.store'), $user);

        $response->assertSessionHasErrors([
            'registration_index' => 'С таким индексом админа нет.',
        ]);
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
        $user = User::factory()->userRegistrationTrue()->create(
            [
                'name' => 'Петя',
                'role_id' => 1,
                'registration_index' => 333,
            ]
        );
        $response = $this->get(route('user.edit', ['user' => $user]));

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
     * Test route user.edit gate admin-panel user.
     */
    public function test_route_user_edit_gate_admin_panel_user(): void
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
        $user = User::factory()->userRegistrationTrue()->create(
            [
                'name' => 'Петя',
                'role_id' => 1,
                'registration_index' => 333,
            ]
        );

        Gate::define('admin-panel', fn() => false);

        $response = $this->actingAs($user)->get(route('user.edit', ['user' => $user]));

        $response->assertOk();
    }

    /**
     * Test route user.edit gate admin-panel admin.
     */
    public function test_route_user_edit_gate_admin_panel_admin(): void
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
        $user = User::factory()->userRegistrationTrue()->create(
            [
                'name' => 'Петя',
                'role_id' => 1,
                'registration_index' => 333,
            ]
        );
        Gate::define('admin-panel', fn() => true);

        $response = $this->actingAs($admin)->get(route('user.edit', ['user' => $user]));

        $response->assertOk();
    }

    /**
     * Test route user.edit gate admin-panel other user.
     */
    public function test_route_user_edit_gate_admin_panel_other_user(): void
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
        $user = User::factory()->userRegistrationTrue()->create(
            [
                'name' => 'Петя',
                'role_id' => 1,
                'registration_index' => 333,
            ]
        );
        $other_user = User::factory()->userRegistrationTrue()->create(
            [
                'name' => 'Петя',
                'role_id' => 1,
                'registration_index' => 333,
            ]
        );

        Gate::define('admin-panel', fn() => false);

        $response = $this->actingAs($user)->get(route('user.edit', ['user' => $other_user]));

        $response->assertStatus(403);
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
     * Test route user.update middleware auth.
     */
    public function test_route_user_update_middleware_auth(): void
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
        $user = User::factory()->userRegistrationTrue()->create(
            [
                'name' => 'Петя',
                'email' => 'peta@example.com',
                'role_id' => 1,
                'registration_index' => 333,
            ]
        );

        $user_update = [
            'name' => 'Петя',
            'email' => 'peta@example.com',
            'role_id' => '1',
        ];

        $response = $this->put(route('user.update', $user), $user_update);

        $response->assertRedirect(route('login'));
    }

    /**
     * Test route user.update middleware verified.
     */
    public function test_route_user_update_middleware_verified(): void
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
                'email' => 'peta@example.com',
                'role_id' => 1,
                'registration_index' => 333,
                'is_active' => true,
            ]
        );
        $user_update = [
            'name' => 'Петя',
            'email' => 'peta@example.com',
            'role_id' => '1',
        ];
        $response = $this->actingAs($user)->put(route('user.update', $user), $user_update);

        $response->assertRedirect(route('verification.notice'));
    }

    /**
     * Test route user.update middleware active.
     */
    public function test_route_user_update_middleware_active(): void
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

        $user_update = [
            'name' => 'Петя',
            'email' => 'peta@example.com',
            'role_id' => '1',
        ];

        $response = $this->actingAs($user)->put(route('user.update', $user), $user_update);

        $response->assertRedirect(route('login'));
    }

    /**
     * Test route user.update invalid.
     */
    public function test_route_user_update_invalid(): void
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
        $user = User::factory()->userRegistrationTrue()->create(
            [
                'name' => 'Петя',
                'email' => 'peta@example.com',
                'role_id' => 1,
                'registration_index' => 333,
            ]
        );

        $user_update = [
            'name' => '',
            'email' => 'petaexample.com',
            'role_id' => '',
        ];

        $response = $this->actingAs($user)->put(route('user.update', $user), $user_update);

        $response->assertSessionHasErrors(['name', 'email', 'role_id']);
    }

    /**
     * Test route user update valid.
     */
    public function test_route_user_update_valid(): void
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
        $user = User::factory()->userRegistrationTrue()->create(
            [
                'name' => 'Петя',
                'email' => 'peta@example.com',
                'role_id' => 1,
                'registration_index' => 333,
            ]
        );

        $user_update = [
            'name' => 'Ослик',
            'email' => 'pet@example.com',
            'role_id' => '1',
        ];

        $response = $this->actingAs($user)->put(route('user.update', $user), $user_update);

        $response->assertValid();
    }

    /**
     * Test route user update no second admin.
     */
    public function test_route_user_update_no_second_admin(): void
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

        $admin_update = [
            'name' => 'Ослик',
            'email' => 'pet@example.com',
            'role_id' => '1',
        ];

        $response = $this->actingAs($admin)->put(route('user.update', $admin), $admin_update);

        $response->assertSessionHasErrors([
            'role_id' => 'Невозможно изменить роль: в группе должен быть хотя бы еще один админ.',
        ]);
    }

    /**
     * Test route user update is second admin.
     */
    public function test_route_user_update_is_second_admin(): void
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
                'email' => 'ivan@example.com',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );

        User::factory()->adminRegistration()->create(
            [
                'name' => 'Петя',
                'email' => 'peta@example.com',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );

        $admin_update = [
            'name' => 'Ослик',
            'email' => 'ivan@example.com',
            'role_id' => '1',
        ];

        $response = $this->from(route('user.edit', $admin))
            ->actingAs($admin)
            ->put(route('user.update', $admin), $admin_update);

        $response->assertRedirect(route('user.edit', $admin));
    }

    /**
     * Test route user update is second admin session has.
     */
    public function test_route_user_update_is_second_admin_session_has(): void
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
                'email' => 'ivan@example.com',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );

        User::factory()->adminRegistration()->create(
            [
                'name' => 'Петя',
                'email' => 'peta@example.com',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );

        $admin_update = [
            'name' => 'Ослик',
            'email' => 'ivan@example.com',
            'role_id' => '1',
        ];

        $response = $this->from(route('user.edit', $admin))
            ->actingAs($admin)
            ->put(route('user.update', $admin), $admin_update);

        $response->assertSessionHas('status', 'Данные обновлены успешно.');
    }

    /**
     * Test route user update is second admin database has.
     */
    public function test_route_user_update_is_second_admin_database_has(): void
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
                'email' => 'ivan@example.com',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );

        User::factory()->adminRegistration()->create(
            [
                'name' => 'Петя',
                'email' => 'peta@example.com',
                'role_id' => 2,
                'registration_index' => 333,
            ]
        );

        $admin_update = [
            'name' => 'Ослик',
            'email' => 'ivan@example.com',
            'role_id' => '1',
        ];

        $this->actingAs($admin)
            ->put(route('user.update', $admin), $admin_update);

        $this->assertDatabaseHas('users', [
            'name' => 'Ослик',
            'email' => 'ivan@example.com',
            'role_id' => '1',
        ]);
    }

    /**
     * Test route user update email.
     */
    public function test_route_user_update_email(): void
    {

        Event::fake([Registered::class]);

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

        $user = User::factory()->userRegistrationTrue()->create(
            [
                'name' => 'Петя',
                'email' => 'peta@example.com',
                'role_id' => 1,
                'registration_index' => 333,
            ]
        );

        $user_update = [
            'name' => 'Ослик',
            'email' => 'pet@example.com',
            'role_id' => 1,
        ];

        $response = $this->actingAs($user)
            ->put(route('user.update', $user), $user_update);

        $response->assertRedirect(route('verification.notice'));
    }

    /**
     * Test route user update email event.
     */
    public function test_route_user_update_email_event(): void
    {

        Event::fake([Registered::class]);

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

        $user = User::factory()->userRegistrationTrue()->create(
            [
                'name' => 'Петя',
                'email' => 'peta@example.com',
                'role_id' => 1,
                'registration_index' => 333,
            ]
        );

        $user_update = [
            'name' => 'Ослик',
            'email' => 'pet@example.com',
            'role_id' => 1,
        ];

        $this->actingAs($user)
            ->put(route('user.update', $user), $user_update);

        Event::assertDispatched(Registered::class, function (Registered $event) use ($user) {
            return $event->user->id === $user->id;
        });
    }

    /**
     * Test route user update email database has.
     */
    public function test_route_user_update_email_database_has(): void
    {

        Event::fake([Registered::class]);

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

        $user = User::factory()->userRegistrationTrue()->create(
            [
                'name' => 'Петя',
                'email' => 'peta@example.com',
                'role_id' => 1,
                'registration_index' => 333,
            ]
        );

        $user_update = [
            'name' => 'Ослик',
            'email' => 'pet@example.com',
            'role_id' => 1,
        ];

        $this->actingAs($user)
            ->put(route('user.update', $user), $user_update);

        $this->assertDatabaseHas('users', [
            'name' => 'Ослик',
            'email' => 'pet@example.com',
            'email_verified_at' => null,
        ]);
    }
}
