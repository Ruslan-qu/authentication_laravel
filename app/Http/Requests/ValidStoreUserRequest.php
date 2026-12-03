<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ValidStoreUserRequest extends FormRequest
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
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role_id' => ['required'],
            'registration_index' =>
            [
                'required',
                'string',
                'min:3',
                'max:255',
                Rule::when(
                    $this->integer('role_id') === 2,
                    [
                        Rule::unique('users')->where(fn($query) => $query->where('role_id', 2))
                    ]
                ),
            ]
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {

                // Если базовые правила уже не прошли, прервать проверку.
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $exists = User::where('registration_index', $this->registration_index)->exists();

                if (!$exists && $this->role_id == 1) {
                    $validator->errors()->add(
                        'registration_index', 
                        'С таким индексом админа нет.'
                    );
                }
            }
        ];
    }
}
