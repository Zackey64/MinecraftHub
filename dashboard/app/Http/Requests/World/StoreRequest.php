<?php

namespace App\Http\Requests\World;

use App\Enums\Difficulty;
use App\Enums\Gamemode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50', 'unique:worlds,name'],
            'version' => ['required', 'string', 'max:255'],
            'seed' => ['nullable', 'string', 'max:255'],
            'gamemode' => ['required', Rule::enum(Gamemode::class)],
            'difficulty' => ['required', Rule::enum(Difficulty::class)],
        ];
    }
}
