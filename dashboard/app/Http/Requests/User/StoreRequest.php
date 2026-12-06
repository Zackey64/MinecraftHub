<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50', 'unique:users,name'],
            'password' => ['required', 'string', 'min:8'],
            // Java Edition
            'java_name' => ['nullable', 'required_with:java_uuid', 'string', 'max:16'],
            'java_uuid' => ['nullable', 'required_with:java_name', 'uuid', 'unique:users,java_uuid'],
            // Bedrock Edition
            'bedrock_name' => ['nullable', 'required_with:bedrock_uuid', 'string', 'max:50'],
            'bedrock_uuid' => ['nullable', 'required_with:bedrock_name', 'uuid', 'unique:users,bedrock_uuid'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'ユーザー名は必須です。',
            'name.string' => 'ユーザー名は文字列である必要があります。',
            'name.max' => 'ユーザー名は50文字以内である必要があります。',
            'password.min' => 'パスワードは8文字以上である必要があります。',
            'name.unique' => 'そのユーザー名は既に使用されています。',
            'password.required' => 'パスワードは必須です。',
            'password.string' => 'パスワードは文字列である必要があります。',
            'password.min' => 'パスワードは8文字以上である必要があります。',
            'password.confirmed' => 'パスワード確認が一致しません。',
            'java_name.required_with' => 'Java名はJava UUIDが存在する場合に必須です。',
            'java_name.string' => 'Java名は文字列である必要があります。',
            'java_name.max' => 'Java名は16文字以内である必要があります。',
            'java_uuid.required_with' => 'Java UUIDはJava名が存在する場合に必須です。',
            'java_uuid.uuid' => 'Java UUIDは有効なUUIDである必要があります。',
            'java_uuid.unique' => 'そのJava UUIDは既に使用されています。',
            'bedrock_name.required_with' => 'Bedrock名はBedrock UUIDが存在する場合に必須です。',
            'bedrock_name.string' => 'Bedrock名は文字列である必要があります。',
            'bedrock_name.max' => 'Bedrock名は50文字以内である必要があります。',
            'bedrock_uuid.required_with' => 'Bedrock UUIDはBedrock名が存在する場合に必須です。',
            'bedrock_uuid.uuid' => 'Bedrock UUIDは有効なUUIDである必要があります。',
            'bedrock_uuid.unique' => 'そのBedrock UUIDは既に使用されています。',
        ];
    }
}
