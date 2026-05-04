<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateActivityRequest extends FormRequest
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
            'lead_id' => ['required', 'exists:leads,id'],
            'deal_id' => ['nullable', 'exists:deals,id'],
            'user_id' => ['nullable', 'exists:users,id'],
            'type' => ['required', 'in:call,email,meeting,note,task,automation'],
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', 'in:open,done,canceled'],
            'due_at' => ['nullable', 'date'],
            'completed_at' => ['nullable', 'date'],
            
        ];
    }
}
