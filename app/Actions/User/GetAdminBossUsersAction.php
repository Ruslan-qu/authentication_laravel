<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

final readonly class GetAdminBossUsersAction
{
    /**
     * Получение пользователей.
     */
    public function execute(User $user): null|Collection
    {
        $users = null;
        
        if (Gate::allows('one-admin-panel')) {
            $users = User::where('registration_index', $user->registration_index)
                ->get();
        }

        if (Gate::allows('boss-panel')) {
            $users = User::whereNot('role_id', 3)->orderBy('registration_index')->get();
        }
        

        return $users;
    }
}