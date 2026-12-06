<x-layouts.app title="World">

<div class="flex flex-col gap-4">

    <!-- タイトル -->
    <h1 class="text-xl font-bold text-main">新規ワールド作成</h1>

    <form action="{{ route('worlds.store') }}" method="POST">
        @csrf
        <div class="flex flex-col gap-4">
            <div class="p-4 flex flex-col gap-2 border border-gray-300 rounded-lg">
                <x-form.input
                    name="name"
                    label="ワールド名"
                    type="text"
                    :value="'新規ワールド'"
                />
                <x-form.input
                    name="seed"
                    label="シード値"
                    type="text"
                />
                <p class="text-medium text-gray-600 font-bold mt-4">
                    サーバー設定
                </p>
                <x-form.select
                    name="version"
                    label="バージョン"
                    :options="$versions"
                    :value="$versions[0] ?? null"
                />
                <p class="text-medium text-gray-600 font-bold mt-4">
                    ゲーム設定
                </p>
                <x-form.select
                    name="gamemode"
                    label="ゲームモード"
                    :options="\App\Enums\Gamemode::cases()"
                    :value="\App\Enums\Gamemode::Survival"
                />
                <x-form.select
                    name="difficulty"
                    label="難易度"
                    :options="\App\Enums\Difficulty::cases()"
                    :value="\App\Enums\Difficulty::Normal"
                />
            </div>
            <div class="flex gap-4">
                <x-form.button class="w-full" type="button" color="secondary" onclick="location.href='{{ route('worlds.index') }}'">
                    キャンセル
                </x-form.button>
                <x-form.button class="w-full" type="submit">
                    作成
                </x-form.button>
            </div>
        </div>
    </form>

</div>

</x-layouts.app>