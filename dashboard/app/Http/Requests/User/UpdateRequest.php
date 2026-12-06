<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:50',
                Rule::unique('users', 'name')->ignore($user),
            ],
            'password' => ['nullable', 'string', 'min:8'],
            // Java Edition
            'java_name' => ['nullable', 'required_with:java_uuid', 'string', 'max:16'],
            'java_uuid' => ['nullable', 'required_with:java_name', 'uuid',
                Rule::unique('users', 'java_uuid')->ignore($user),
            ],
            // Bedrock Edition
            'bedrock_name' => ['nullable', 'required_with:bedrock_uuid', 'string', 'max:50'],
            'bedrock_uuid' => ['nullable', 'required_with:bedrock_name', 'uuid',
                Rule::unique('users', 'bedrock_uuid')->ignore($user),
            ],
        ];
    }
}
