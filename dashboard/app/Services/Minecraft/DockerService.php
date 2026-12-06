<?php

namespace App\Services\Minecraft;

use App\Models\World;
use Illuminate\Support\Facades\Process;
use RuntimeException;

class DockerService
{
    // Dockerコマンドを実行するための内部メソッド
    private function run(array $arguments, int $timeout = 60): string
    {
        return trim(
            Process::timeout($timeout)
                ->run(['docker', ...$arguments])
                ->throw()
                ->output()
        );
    }

    // Dockerのサーバーバージョンを取得するメソッド
    public function version(): string
    {
        return $this->run(['version', '--format', '{{.Server.Version}}']);
    }

    // MinecraftHub用のDockerコンテナ一覧を取得するメソッド
    public function containers(): array
    {
        $output = $this->run([
            'ps', '-a',
            '--filter', 'label=minecraft-hub=true',
            '--format', '{{json .}}',
        ]);

        if ($output === '') {
            return [];
        }

        return array_map(
            fn ($line) => json_decode($line, true, 512, JSON_THROW_ON_ERROR),
            explode("\n", $output),
        );
    }

    // コンテナの存在確認
    public function exists(World $world): bool
    {
        return collect($this->containers())
            ->contains('Names', $world->container_name);
    }

    // 稼働状態の取得
    public function status(World $world): string
    {
        if (! $this->exists($world)) {
            return 'not_created';
        }

        return $this->run([
            'inspect',
            '--format', '{{.State.Status}}',
            $world->container_name,
        ]);
    }

    // コンテナ起動
    public function start(World $world): void
    {
        $this->run([
            'start',
            $world->container_name,
        ]);
    }

    // コンテナ停止
    public function stop(World $world): void
    {
        $this->run([
            'stop', '--time', '120',
            $world->container_name,
        ], 150);
    }

    // コンテナ作成
    public function create(World $world): string
    {
        if ($this->exists($world)) {
            throw new RuntimeException(
                'コンテナが既に存在します。'
            );
        }

        foreach ([
            'image',
            'memory',
            'max_players',
            'host_data_path',
            'java_port',
            'bedrock_port',
            'plugins',
        ] as $key) {
            if (blank(config("minecraft.{$key}"))) {
                throw new RuntimeException(
                    "Minecraftの設定が不足しています: {$key}"
                );
            }
        }

        $hostDataPath = config('minecraft.host_data_path');

        if (blank($hostDataPath)) {
            throw new RuntimeException(
                'ホスト側のデータパスが設定されていません。'
            );
        }

        $hostPath = rtrim($hostDataPath, '/')
            .'/'.$world->directory_name;

        $environment = [
            'EULA' => 'TRUE',
            'TYPE' => 'PAPER',
            'VERSION' => $world->version,

            // Server Settings
            'MEMORY' => config('minecraft.memory'),
            'MOTD' => $world->name,
            'MAX_PLAYERS' => config('minecraft.max_players'),

            // World Settings
            'MODE' => $world->gamemode->value,
            'DIFFICULTY' => $world->difficulty->value,
            'SEED' => $world->seed ?? '',

            // Security
            'ONLINE_MODE' => 'TRUE',
            'ENABLE_WHITELIST' => 'TRUE',
            'ENFORCE_WHITELIST' => 'TRUE',
            'EXISTING_WHITELIST_FILE' => 'SKIP',

            // RCON
            'ENABLE_RCON' => 'TRUE',

            // Plugins
            'PLUGINS' => implode("\n", config('minecraft.plugins')),
        ];

        $arguments = [
            'create',

            '--name', $world->container_name,

            '--label', 'minecraft-hub=true',
            '--label', "minecraft-hub.world-id={$world->id}",

            '--restart', 'no',

            // Ports
            '--publish', config('minecraft.java_port').':25565/tcp',
            '--publish', config('minecraft.bedrock_port').':19132/udp',
            '--publish', config('minecraft.bedrock_port').':19132/tcp',

            // Volume
            '--mount', "type=bind,source={$hostPath},target=/data",
        ];

        foreach ($environment as $key => $value) {
            $arguments[] = '--env';
            $arguments[] = "{$key}={$value}";
        }

        $arguments[] = config('minecraft.image');

        return $this->run($arguments, 300);
    }

    // コンテナ削除
    public function remove(World $world): void
    {
        $this->run([
            'rm',
            $world->container_name,
        ]);
    }

    // ログ取得
    public function logs(World $world): string
    {
        return $this->run([
            'logs', '--tail', '100',
            $world->container_name,
        ]);
    }

    // サーバーの状態を取得
    public function serverStatus(World $world): string
    {
        if (! $this->exists($world)) {
            return 'stopped';
        }

        $state = json_decode(
            $this->run([
                'inspect',
                '--format', '{{json .State}}',
                $world->container_name,
            ]),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        if ($state['Status'] === 'restarting') {
            return 'starting';
        }

        if ($state['Status'] !== 'running') {
            return 'stopped';
        }

        return match ($state['Status']) {
            'created', 'exited' => 'stopped',
            'running' => match ($state['Health']['Status'] ?? null) {
                'healthy' => 'running',
                default => 'starting',
            },
            default => 'starting',
        };
    }

    // Minecraftコマンド実行
    public function rcon(World $world, string $command): string
    {
        return $this->run([
            'exec',
            $world->container_name,
            'rcon-cli',
            $command,
        ]);
    }
}
