<?php

namespace App\Http\Requests\World;

use App\Enums\Difficulty;
use App\Enums\Gamemode;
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
        return [
            'name' => ['required', 'string', 'max:50',
                Rule::unique('worlds', 'name')->ignore($this->route('world')),
            ],
            'gamemode' => ['required', Rule::enum(Gamemode::class)],
            'difficulty' => ['required', Rule::enum(Difficulty::class)],
        ];
    }
}
