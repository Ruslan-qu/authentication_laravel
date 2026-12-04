<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Validator;

class ValidAuthorizationUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'registration_index' =>
            [
                'required',
                'string',
            ]
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {

                $exists = User::where('registration_index', $this->registration_index)->exists();

                if (!$exists) {
                    $validator->errors()->add(
                        'registration_index',
                        'Указанный индекс не найден.'
                    );
                }
            }
        ];
    }

    /**
     * Попытка аутентификации пользователя по учетным данным из запроса.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {

        if (! Auth::attempt($this->only('email', 'password', 'registration_index'), $this->boolean('remember'))) {

            throw ValidationException::withMessages([
                'error' => 'Указанные учетные данные не соответствуют.',
            ]);
        }

        // Проверяем активность после успешной проверки пароля
        if (! Auth::user()->is_active) {
            Auth::logout();
            $this->session()->invalidate();
            $this->session()->regenerateToken();

            throw ValidationException::withMessages([
                'error' => 'Доступ закрыт. Свяжитесь с админом для разблокировки.',
            ]);
        }
    }

}
