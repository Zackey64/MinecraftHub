<x-layouts.app title="User">

<div class="flex flex-col gap-4">

    <!-- タイトル -->
    <h1 class="text-xl font-bold text-main">登録ユーザー情報編集</h1>

    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="flex flex-col gap-4">
            <div class="p-4 flex flex-col gap-2 border border-gray-300 rounded-lg">
                <x-form.input
                    name="name"
                    label="ユーザー名"
                    type="text"
                    value="{{ old('name', $user->name) }}"
                />
                <x-form.input
                    name="password"
                    label="新しいパスワード"
                    type="password"
                    autocomplete="new-password"
                />
                <p class="text-medium text-gray-600 font-bold mt-4">
                    Java Edition アカウント
                </p>
                <x-form.input
                    name="java_name"
                    label="Java ID"
                    type="text"
                    value="{{ old('java_name', $user->java_name) }}"
                />
                <x-form.input
                    name="java_uuid"
                    label="Java UUID"
                    type="text"
                    value="{{ old('java_uuid', $user->java_uuid) }}"
                />
                <p class="text-medium text-gray-600 font-bold mt-4">
                    Bedrock Edition アカウント
                </p>
                <x-form.input
                    name="bedrock_name"
                    label="Bedrock ID"
                    type="text"
                    value="{{ old('bedrock_name', $user->bedrock_name) }}"
                />
                <x-form.input
                    name="bedrock_uuid"
                    label="Bedrock UUID"
                    type="text"
                    value="{{ old('bedrock_uuid', $user->bedrock_uuid) }}"
                />
            </div>
            <div class="flex gap-4">
                <x-form.button class="w-full" type="button" color="secondary" onclick="location.href='{{ route('users.index') }}'">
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
        action="{{ route('users.destroy', $user) }}"
        method="POST"
        onsubmit="return confirm('本当に削除しますか？')"
    >
        @csrf
        @method('DELETE')
    </form>

</div>

</x-layouts.app>