<x-layouts.app title="User">

<div class="flex flex-col gap-4">

    <!-- タイトル -->
    <h1 class="text-xl font-bold text-main">ワールド編集</h1>

    <form action="{{ route('worlds.update', $world) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="flex flex-col gap-4">
            <div class="p-4 flex flex-col gap-2 border border-gray-300 rounded-lg">
                <x-form.input
                    name="name"
                    label="ワールド名"
                    type="text"
                    :value="old('name', $world->name)"
                />
                <x-form.input
                    name="seed"
                    label="シード値"
                    type="text"
                    :value="$world->seed"
                    disabled
                    class="bg-gray-100 text-gray-600 cursor-default"
                />
                <p class="text-medium text-gray-600 font-bold mt-4">
                    サーバー設定
                </p>
                <x-form.input
                    name="version"
                    label="バージョン"
                    type="text"
                    :value="$world->version"
                    disabled
                    class="bg-gray-100 text-gray-600 cursor-default"
                />
                <p class="text-medium text-gray-600 font-bold mt-4">
                    ゲーム設定
                </p>
                <x-form.select
                    name="gamemode"
                    label="ゲームモード"
                    :options="\App\Enums\Gamemode::cases()"
                    :value="old('gamemode', $world->gamemode)"
                />
                <x-form.select
                    name="difficulty"
                    label="難易度"
                    :options="\App\Enums\Difficulty::cases()"
                    :value="old('difficulty', $world->difficulty)"
                />
            </div>
            <div class="flex gap-4">
                <x-form.button class="w-full" type="button" color="secondary" onclick="location.href='{{ route('worlds.index') }}'">
                    キャンセル
                </x-form.button>
                <x-form.button class="w-full" type="submit" color="danger" form="delete-form">
                    削除
                </x-form.button>
                <x-form.button class="w-full" type="submit">
                    更新
                </x-form.button>
            </div>
        </div>
    </form>
    <form
        id="delete-form"
        action="{{ route('worlds.destroy', $world) }}"
        method="POST"
        onsubmit="return confirm('本当に削除しますか？')"
    >
        @csrf
        @method('DELETE')
    </form>

</div>

</x-layouts.app>