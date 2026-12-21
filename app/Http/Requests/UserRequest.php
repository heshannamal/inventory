<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userId = $this->route('user');
        $isUpdate = !empty($userId);

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId)->whereNull('deleted_at'),
            ],
            'password' => $isUpdate ? ['nullable', 'string', 'min:8'] : ['required', 'string', 'min:8'],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['required', 'string', 'exists:roles,name'],
            'user_group_ids' => ['required', 'array', 'min:1'],
            'user_group_ids.*' => ['required', 'integer', 'exists:user_groups,id'],
            'inventory_type_ids' => ['required', 'array', 'min:1'],
            'inventory_type_ids.*' => ['required', 'integer', 'exists:inventory_types,id'],
            'profile_pic_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'The name field is required.',
            'email.required' => 'The email field is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered.',
            'password.required' => 'The password field is required.',
            'password.min' => 'The password must be at least 8 characters.',
            'roles.required' => 'Please select at least one user role.',
            'roles.array' => 'The user roles field must be a valid list.',
            'roles.min' => 'Please select at least one user role.',
            'roles.*.exists' => 'One or more selected roles are invalid.',
            'user_group_ids.required' => 'Please select at least one user group.',
            'user_group_ids.array' => 'The user groups field must be a valid list.',
            'user_group_ids.min' => 'Please select at least one user group.',
            'user_group_ids.*.exists' => 'One or more selected user groups are invalid.',
            'inventory_type_ids.required' => 'Please select at least one inventory type.',
            'inventory_type_ids.array' => 'The inventory types field must be a valid list.',
            'inventory_type_ids.min' => 'Please select at least one inventory type.',
            'inventory_type_ids.*.exists' => 'One or more selected inventory types are invalid.',
            'profile_pic_file.image' => 'The profile picture must be an image file.',
            'profile_pic_file.max' => 'The profile picture size must not exceed 2MB.',
        ];
    }
}
