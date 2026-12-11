<?php

namespace App\Http\Requests\Role;

use App\Models\Role;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Illuminate\Http\Request;

class UpdateRoleRequest extends FormRequest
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
            'name' => [
                'required',
                'string',
                'min:3',
                'max:255',
                Rule::unique(Role::class, 'name')->ignore($this->route('role'))
            ],
        ];
    }

    /**
     * Дополнительная проверка после основной валидации
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {

                // Если базовые правила уже упали, проверять изменения нет смысла.
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                // Получаем модель
                $role = $this->route('role');

                // Заполняем модель провалидированными данными
                $role->fill($validator->validated());

                if ($role->isClean()) {
                    $validator->errors()->add('error', 'Нет изменений');
                }
            }
        ];
    }
}
