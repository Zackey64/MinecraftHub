<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // 既に管理者ユーザーが存在する場合は処理を中断
        if (User::where('is_admin', true)->exists()) {
            return;
        }

        // 環境ファイルからコンフィグ経由で管理者情報を読込
        $name = config('admin.name');
        $password = config('admin.password');

        // 管理者情報が設定されていない場合はエラー
        if (blank($name) || blank($password)) {
            throw new RuntimeException(
                '管理者情報が設定されていません。'
            );
        }

        // 管理者ユーザーを作成
        $user = new User;
        $user->name = $name;
        $user->password = $password;
        $user->is_admin = true;
        $user->save();
    }
}
