<x-layouts.app title="User">

<div class="flex flex-col gap-4">

    <!-- 上部セクション（タイトル＋新規作成ボタン） -->
    <div class="flex justify-between items-center">
        <!-- タイトル -->
        <h1 class="text-2xl font-bold text-main">ユーザー一覧</h1>
        <!-- 新規作成ボタン（管理者のみ表示） -->
        @can('create', App\Models\User::class)
            <x-form.button onclick="location.href='{{ route('users.create') }}'">
                新規作成
            </x-form.button>
        @endcan
    </div>
    
    <!-- ユーザー一覧 -->
    @forelse($users as $user)
    <div class="p-4 flex flex-col gap-2 border border-gray-300 rounded-lg">
        <!-- 上部セクション（ユーザー名＋編集） -->
        <div class="flex justify-between items-start border-b border-gray-300">
            <!-- ユーザー名 -->
            <p class="font-bold text-xl">{{ $user->name }}</p>
            <!-- 編集ボタン（管理者のみ表示） -->
            @can('update', $user)
                <button onclick="location.href='{{ route('users.edit', $user) }}'">
                    <p class="text-main font-bold text-sm">編集</p>
                </button>
            @endcan
        </div>

        <div class="flex text-gray-600">
            <div class="w-full flex flex-col justify-center items-center">
                <span class="text-sm">Java Edition Account</span>
                <span class="text-lg font-bold">{{ $user->java_name ? $user->java_name : '-' }}</span>
            </div>
            <div class="w-full flex flex-col justify-center items-center">
                <span class="text-sm">Bedrock Edition Account</span>
                <span class="text-lg font-bold">{{ $user->bedrock_name ? $user->bedrock_name : '-' }}</span>
            </div>
        </div>

    </div>
    @empty
        <p>登録されているユーザーはいません。</p>
    @endforelse

</div>  

</x-layouts.app>