<?php

namespace App\Models;

use App\Enums\Difficulty;
use App\Enums\Gamemode;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class World extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'version',
        'seed',
        'gamemode',
        'difficulty',
    ];

    protected function casts(): array
    {
        return [
            'gamemode' => Gamemode::class,
            'difficulty' => Difficulty::class,
            'last_played_at' => 'datetime',
        ];
    }

    // コンテナ名を取得するアクセサ
    protected function containerName(): Attribute
    {
        return Attribute::make(
            get: fn (): string => "mc-world-{$this->id}",
        );
    }

    // ディレクトリ名を取得するアクセサ
    protected function directoryName(): Attribute
    {
        return Attribute::make(
            get: fn (): string => "world-{$this->id}",
        );
    }

    // ディレクトリのフルパスを取得するアクセサ
    protected function directoryPath(): Attribute
    {
        return Attribute::make(
            get: fn (): string => config('minecraft.data_path').'/'.$this->directory_name,
        );
    }
}
