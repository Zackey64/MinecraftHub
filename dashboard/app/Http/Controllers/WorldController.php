<?php

namespace App\Http\Controllers;

use App\Http\Requests\World\StoreRequest;
use App\Http\Requests\World\UpdateRequest;
use App\Models\World;
use App\Services\Minecraft\DockerService;
use App\Services\Minecraft\PaperService;
use App\Services\Minecraft\WorldService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WorldController extends Controller
{
    public function index(WorldService $service): View
    {
        $this->authorize('view', World::class);
        $worlds = World::all();
        // 各ワールドのディレクトリサイズを取得
        $sizes = $worlds->mapWithKeys(fn (World $world) => [
            $world->id => $service->size($world),
        ]);
        $totalSize = $service->totalSize();
        $storageLimit = $service->storageLimit();

        return view('worlds.index', compact('worlds', 'sizes', 'totalSize', 'storageLimit'));
    }

    public function create(PaperService $paper): View
    {
        $this->authorize('create', World::class);
        $versions = $paper->versions();

        return view('worlds.create', compact('versions'));
    }

    public function store(StoreRequest $request, WorldService $service, DockerService $docker): RedirectResponse
    {
        $this->authorize('create', World::class);

        // ワールド作成処理（DB作成＋ディレクトリ生成＋コンテナ作成）
        DB::transaction(function () use ($request, $service, $docker) {
            $world = World::create($request->validated());
            $service->createDirectory($world);
            $service->generateWhitelist($world); // コンテナ起動時でもいいかも．．．
            if (! $docker->exists($world)) {
                $docker->create($world);
            }
        });

        return redirect()->route('worlds.index')
            ->with('success', 'ワールドを作成しました。');
    }

    public function edit(World $world): View
    {
        $this->authorize('update', $world);

        return view('worlds.edit', compact('world'));
    }

    public function update(UpdateRequest $request, World $world, DockerService $docker): RedirectResponse
    {
        $this->authorize('update', $world);

        $world->fill($request->validated());
        // ゲーム設定の変更確認
        $settingsChanged = $world->isDirty([
            'gamemode',
            'difficulty',
        ]);

        // 停止中および設定が変更された場合のみ変更を許可
        if ($settingsChanged &&
            $docker->serverStatus($world) !== 'stopped') {
            return back()->withInput()->withErrors([
                'server' => 'サーバーを停止してから変更してください。',
            ]);
        }

        // 既存コンテナの削除および再生成
        DB::transaction(function () use ($world, $docker, $settingsChanged) {
            if ($settingsChanged) {
                // コンテナ削除
                if ($docker->exists($world)) {
                    $docker->remove($world);
                }
                // コンテナ生成
                $docker->create($world);
            }
            // DB更新
            $world->save();
        });

        return redirect()->route('worlds.index')
            ->with('success', 'ワールドを更新しました。');
    }

    public function destroy(World $world, WorldService $service, DockerService $docker): RedirectResponse
    {
        $this->authorize('delete', $world);

        // 停止中のみ削除を許可
        if ($docker->serverStatus($world) !== 'stopped') {
            return back()->withErrors([
                'server' => 'サーバーを停止してから削除してください。',
            ]);
        }

        // ワールド削除処理（コンテナ削除＋ディレクトリ削除＋DB削除）
        DB::transaction(function () use ($world, $service, $docker) {
            if ($docker->exists($world)) {
                $docker->remove($world);
            }
            $service->deleteDirectory($world);
            $world->delete();
        });

        return redirect()->route('worlds.index')
            ->with('success', 'ワールドを削除しました。');
    }
}
