<x-layouts.app title="User">

<div class="flex flex-col gap-4">

    <!-- タイトル -->
    <h1 class="text-xl font-bold text-main">ユーザー</h1>

    <!-- ユーザー一覧 -->
    @forelse($users as $user)
    <div class="p-4 flex flex-col gap-2 border border-gray-300 rounded-lg">
        <!-- ユーザー名 -->
        <div class="flex justify-between items-start border-b border-gray-300">
            <p class="font-bold text-xl">{{ $user->name }}</p>
            <!-- 編集ボタン（管理者のみ表示） -->
            @if (auth()->user()->is_admin)
                <button onclick="location.href='{{ route('users.edit', $user) }}'">
                    <p class="text-main font-bold text-sm">編集</p>
                </button>
            @endif
        </div>

        <div class="flex justify-between text-gray-600">
            <span>ユーザー名 (Java Edition)</span>
            <span>{{ $user->java_name ? $user->java_name : '-' }}</span>
        </div>
        <div class="flex justify-between text-gray-600">
            <span>ユーザー名 (Bedrock Edition)</span>
            <span>{{ $user->bedrock_name ? $user->bedrock_name : '-' }}</span>
        </div>
    </div>
    @empty
        <p>登録されているユーザーはいません。</p>
    @endforelse

    <!-- 新規作成ボタン（管理者のみ表示） -->
    @if (auth()->user()->is_admin)
        <x-form.button class="w-full" onclick="location.href='{{ route('users.create') }}'">
            新規作成
        </x-form.button>
    @endif

</div>  

</x-layouts.app>