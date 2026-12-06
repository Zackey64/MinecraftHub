<header class="sticky top-0 z-1000 bg-main-soft border-b border-gray-300 p-4">

    <div class="flex items-center justify-between">

        {{-- ロゴ --}}
        <a href="{{ route('dashboard.index') }}"
            class="flex gap-4 items-center justify-center"
        >
            <img
                src="{{ asset('images/logo.png') }}"
                alt="{{ config('app.name') }}"
                class="size-8 object-contain"
            >
            <p class="text-main text-xl font-bold">
                {{ config('app.name') }}
            </p>
        </a>

        {{-- ユーザー情報 --}}
        <div class="flex items-center gap-4">
            <p class="text-gray-600 font-medium">
                {{ auth()->user()->name }}
            </p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="flex items-center">
                    <i data-lucide="log-out" class="size-5 text-main"></i>
                </button>
            </form>
        </div>
        
    </div>

</header>