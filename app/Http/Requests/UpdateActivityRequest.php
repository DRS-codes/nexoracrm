<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateActivityRequest extends FormRequest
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
            'lead_id' => 'sometimes|exists:leads,id',
            'deal_id' => 'nullable|exists:deals,id',
            'user_id' => 'nullable|exists:users,id',

            'type' => 'sometimes|in:call,email,meeting,note,task,automation',

            'subject' => 'sometimes|string|max:255',
            'description' => 'nullable|string',

            'status' => 'sometimes|in:open,done,canceled',

            'due_at' => 'nullable|date',
            'completed_at' => 'nullable|date',
        ];
    }
}
