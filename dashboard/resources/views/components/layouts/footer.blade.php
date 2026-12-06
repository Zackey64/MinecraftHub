<footer class="sticky bottom-0 z-1000 bg-main-soft border-t border-gray-300 p-4">

    {{-- ナビゲーション --}}
    <nav class="flex items-center justify-around">
        <x-icon
            route="dashboard"
            icon="layout-dashboard"
            label="ホーム"
        />
        <x-icon
            route="worlds.index"
            icon="globe"
            label="ワールド"
        />
        <x-icon
            route="users.index"
            icon="users"
            label="ユーザー"
        />
        <x-icon
            route="settings.index"
            icon="settings"
            label="設定"
        />
    </nav>

</footer>