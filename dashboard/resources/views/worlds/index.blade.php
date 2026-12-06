<x-layouts.app title="Worlds">

<div class="flex flex-col gap-4">

    <!-- 上部セクション（タイトル＋新規作成ボタン） -->
    <div class="flex justify-between items-center">
        <!-- タイトル -->
        <h1 class="text-2xl font-bold text-main">ワールド一覧</h1>
        <!-- 新規作成ボタン（管理者のみ表示） -->
        @can('create', App\Models\World::class)
            <x-form.button onclick="location.href='{{ route('worlds.create') }}'">
                新規作成
            </x-form.button>
        @endcan
    </div>

    <!-- ストレージ情報 -->
    <div class="p-2 flex flex-col gap-1">
        <div class="flex justify-between">
            <div>
                <span class="text-xl font-bold">{{ \Illuminate\Support\Number::fileSize($totalSize, precision: 2) }}</span>
                <span class="text-sm text-gray-600">/ {{ \Illuminate\Support\Number::fileSize($storageLimit, precision: 2) }}</span>
            </div>
            <span class="text-xl font-bold">
                {{ number_format($totalSize / $storageLimit * 100, 2) }} %
            </span>
            
        </div>
        <x-progress-bar
            :current="$totalSize"
            :total="$storageLimit"
        />
        <div class="flex justify-between">
            <span class="text-sm text-gray-600">設定上の残り容量</span>
            <span class="text-sm text-gray-600">{{ \Illuminate\Support\Number::fileSize($storageLimit - $totalSize, precision: 2) }}</span>
        </div>


    </div>
    <!-- ワールド一覧 -->
    @forelse($worlds as $world)
    <div class="p-4 flex flex-col gap-2 border border-gray-300 rounded-lg">
        <!-- 上部セクション（名称＋編集） -->
        <div class="flex justify-between items-start border-b border-gray-300">
            <!-- ワールド名 -->
            <p class="font-bold text-xl">{{ $world->name }}</p>
            <!-- 編集ボタン（管理者のみ表示） -->
            @can('update', $world)
                <button onclick="location.href='{{ route('worlds.edit', $world) }}'">
                    <p class="text-main font-bold text-sm">編集</p>
                </button>
            @endcan
        </div>

        <div class="flex justify-between text-gray-600">
            <span class="text-sm">{{ $world->seed ? $world->seed : '-' }}</span>
            <span class="text-sm">ver. {{ $world->version }}</span>
        </div>


        <div class="flex text-gray-600">
            <div class="w-full flex flex-col justify-center items-center">
                <span class="text-sm">GameMode</span>
                <span class="text-lg font-bold">{{ $world->gamemode ? $world->gamemode->value : '-' }}</span>
            </div>
            <div class="w-full flex flex-col justify-center items-center">
                <span class="text-sm">Difficulty</span>
                <span class="text-lg font-bold">{{ $world->difficulty ? $world->difficulty->value : '-' }}</span>
            </div>
        </div>

        <div class="flex justify-between text-gray-600">
            <div class="flex gap-2 items-center">
                <i data-lucide="refresh-cw" class="size-4 text-gray-600"></i>
                <span class="text-sm">{{ $world->last_played_at ?? '未起動' }}</span>
            </div>
            <div class="flex gap-2 items-center">
                <i data-lucide="timer" class="size-4 text-gray-600"></i>
                <span class="text-sm">00:00</span>
            </div>
            <div class="flex gap-2 items-center">
                <i data-lucide="folder" class="size-4 text-gray-600"></i>
                <span class="text-sm">{{ \Illuminate\Support\Number::fileSize($sizes[$world->id], precision: 2) }}</span>
            </div>
        </div>
    </div>
    @empty
        <p>登録されているワールドはありません。</p>
    @endforelse

</div>  

</x-layouts.app>