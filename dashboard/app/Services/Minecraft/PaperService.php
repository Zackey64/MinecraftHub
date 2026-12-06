<?php

namespace App\Services\Minecraft;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

// PaperMCのAPIを利用して、利用可能なバージョン情報を取得するサービスクラス
class PaperService
{
    public function versions(): array
    {
        return Cache::remember('paper.versions', 3600, function () {
            $response = Http::withUserAgent(
                config('minecraft.paper.user_agent')
            )
                ->timeout(10)
                ->get(config('minecraft.paper.api_url'))
                ->throw();

            return collect($response->json('versions'))
                ->flatten()
                ->unique()
                ->sort(fn ($a, $b) => version_compare($b, $a))
                ->values()
                ->all();
        });
    }
}
