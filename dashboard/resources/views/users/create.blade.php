<x-layouts.app title="User">

<div class="flex flex-col gap-4">

    <!-- タイトル -->
    <h1 class="text-xl font-bold text-main">新規ユーザー情報作成</h1>

    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        <div class="flex flex-col gap-4">
            <div class="p-4 flex flex-col gap-2 border border-gray-300 rounded-lg">
                <x-form.input
                    name="name"
                    label="ユーザー名"
                    type="text"
                />
                <x-form.input
                    name="password"
                    label="パスワード"
                    type="password"
                />
                <p class="text-medium text-gray-600 font-bold mt-4">
                    Java Edition アカウント
                </p>
                <x-form.input
                    name="java_name"
                    label="Java ID"
                    type="text"
                />

                <x-form.input
                    name="java_uuid"
                    label="Java UUID"
                    type="text"
                />
                <p class="text-medium text-gray-600 font-bold mt-4">
                    Bedrock Edition アカウント
                </p>
                <x-form.input
                    name="bedrock_name"
                    label="Bedrock ID"
                    type="text"
                />
                <x-form.input
                    name="bedrock_uuid"
                    label="Bedrock UUID"
                    type="text"
                />
            </div>
            <div class="flex gap-4">
                <x-form.button class="w-full" type="button" color="secondary" onclick="location.href='{{ route('users.index') }}'">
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