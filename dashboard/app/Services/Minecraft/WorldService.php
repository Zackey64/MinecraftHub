<?php

namespace App\Services\Minecraft;

use App\Models\User;
use App\Models\World;
use Illuminate\Support\Facades\File;
use RuntimeException;

// ワールドの生成や削除の処理を行うサービスクラス
// このクラスを使用することで、Minecraftのワールド管理を簡単に行うことができる
class WorldService
{
    // ワールドのディレクトリを作成
    public function createDirectory(World $world): void
    {
        // ワールドのディレクトリが既に存在するか確認
        if (File::isDirectory($world->directory_path)) {
            throw new RuntimeException('ディレクトリが既に存在します。');
        }

        // ワールドのディレクトリを作成
        if (! File::makeDirectory(
            $world->directory_path,
            0755,
            true
        )) {
            throw new RuntimeException('ディレクトリの生成に失敗しました。');
        }
    }

    // ワールドのディレクトリを削除
    public function deleteDirectory(World $world): void
    {
        // ワールドのディレクトリが既に存在するか確認
        if (! File::isDirectory($world->directory_path)) {
            return;
        }

        // ワールドのディレクトリを削除
        if (! File::deleteDirectory($world->directory_path)) {
            throw new RuntimeException('ディレクトリの削除に失敗しました。');
        }
    }

    // ワールドのホワイトリストを生成するメソッド
    // 現在の登録ユーザーで`whitelist.json`を生成する
    public function generateWhitelist(World $world): void
    {
        $users = User::where('is_admin', false)->get();

        $whitelist = [];

        foreach ($users as $user) {
            // Java Edition
            if ($user->java_name && $user->java_uuid) {
                $whitelist[] = [
                    'uuid' => $user->java_uuid,
                    'name' => $user->java_name,
                ];
            }

            // Bedrock Edition
            if ($user->floodgate_name && $user->bedrock_uuid) {
                $whitelist[] = [
                    'uuid' => $user->bedrock_uuid,
                    'name' => $user->floodgate_name,
                ];
            }
        }

        $json = json_encode(
            $whitelist,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );

        $path = $world->directory_path.'/whitelist.json';

        if (File::put($path, $json) === false) {
            throw new RuntimeException('ホワイトリストの生成に失敗しました。');
        }
    }

    // ワールドのディレクトリサイズを取得（バイト単位）
    public function size(World $world): int
    {
        if (! File::isDirectory($world->directory_path)) {
            return 0;
        }

        return collect(File::allFiles($world->directory_path))
            ->sum(fn ($file) => $file->getSize());
    }

    // サーバ全体のディレクトリサイズを取得（バイト単位）
    public function totalSize(): int
    {
        return collect(File::allFiles(config('minecraft.data_path'), true))
            ->sum(fn ($file) => $file->getSize());
    }

    // サーバ全体のストレージ上限を取得（バイト単位）
    public function storageLimit(): int
    {
        return config('minecraft.storage_limit') * 1024 ** 3;
    }
}
