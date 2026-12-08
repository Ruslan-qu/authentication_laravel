<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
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
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->user()->id)],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
        ];
    }

    /**
     * Дополнительная проверка после основной валидации
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                // Если базовые правила не прошли, дальше не проверяем
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                // Получаем модель
                $user = $this->user();

                // Заполняем модель провалидированными данными
                $user->fill($validator->validated());

                if ($user->isClean()) {
                    $validator->errors()->add('error', 'Нет изменений');
                }
            }
        ];
    }
}
