<?php

namespace App\Http\Requests\Role;

use App\Models\Role;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class DestroyRoleRequest extends FormRequest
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
            //
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                /** @var Role $role */
                $role = $this->route('role');

                if ($role && $role->users()->exists()) {
                    $validator->errors()->add(
                        'error',
                        'Удаление недоступно, роль привязана к пользователям.'
                    );
                }
            }
        ];
    }
}
