<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * ユーザー情報モデル
 */
class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name',
        'password',
        'java_name',
        'java_uuid',
        'bedrock_name',
        'bedrock_uuid',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    // Bedrock版のユーザー名を整形して保存するアクセサ
    // 先頭のドットを付与し、空白をアンダースコアに置換する
    protected function floodgateName(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => filled($this->bedrock_name)
                ? '.'.str_replace(' ', '_', $this->bedrock_name)
                : null,
        );
    }
}
