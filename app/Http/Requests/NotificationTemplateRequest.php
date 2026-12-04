<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NotificationTemplateRequest extends FormRequest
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
     */
    public function rules(): array
    {
        $templateId = $this->route('id');

        return [
            'name'              => 'required|string|max:150',
            'template_key'      => [
                'required',
                'string',
                'max:100',
                Rule::unique('notification_templates', 'template_key')->ignore($templateId)->whereNull('deleted_at'),
            ],
            'function_name'     => 'required|string|max:150',
            'controller'        => 'required|string|max:150',
            'title'             => 'required|string|max:255',
            'modal_title'       => 'nullable|string|max:255',
            'notification_body' => 'nullable|string',
            'modal_footer'      => 'nullable|string',
            'confirm_route'     => 'nullable|string|max:255',
            'reject_route'      => 'nullable|string|max:255',
            'description'       => 'nullable|string|max:1000',
            'is_active'         => 'required|integer|in:0,1',
        ];
    }
}
