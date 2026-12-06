<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class=" bg-gray-100 flex items-center justify-center px-4">

    <main class="w-full max-w-md">

        <div class="p-16 w-full flex flex-col justify-center items-center">
            <img
                src="{{ asset('images/logo.png') }}"
                alt="{{ config('app.name') }}"
                class="size-32 object-contain"
            >
            <h1 class="text-3xl font-bold text-gray-800">
                {{ config('app.name') }}
            </h1>
        </div>

        <div class="bg-white rounded-xl border border-gray-300 p-8">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="flex flex-col gap-4">
                    <x-form.input
                        name="name"
                        label="ユーザー名"
                        type="text"
                        autocomplete="username"
                    />
                    <x-form.input
                        name="password"
                        label="パスワード"
                        type="password"
                        autocomplete="current-password"
                    />
                    <x-form.button>
                        ログイン
                    </x-form.button>
                </div>
            </form>
        </div>

        <p class="p-8 text-center text-xs text-gray-600">
            © 2026 {{ config('app.name') }} ver1.0
        </p>
        
    </main>

</body>
</html>