<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;

final readonly class CreateUserAction
{
    /**
     * Создает нового пользователя.
     *
     * @param array{
     *     name: string,
     *     email: string,
     *     password: string,
     *     registration_index: string,
     *     role_id: int
     * } $data
     */
    public function execute(array $data): User
    {
        $exists = User::where('registration_index', $data['registration_index'])->exists();
        
        $user = new User;
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->password = $data['password'];
        $user->registration_index = $data['registration_index'];
        if ($exists == true && $data['role_id'] == 1) {
            $user->role_id = $data['role_id'];
        }
        if ($exists == false && $data['role_id'] == 2) {
            $user->is_active = true;
        }
        $user->save();

        return $user;
    }
}
