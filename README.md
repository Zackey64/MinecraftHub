
# MinecraftHub

Minecraft Java Editionのサーバー管理システム。



## ディレクトリ構成
```
HomeDock/
├── .git/
├── .gitignore
├── .env.example
├── README.md
│
├── dashboard/       # Laravel
│   ├── app/
│   ├── resources/
│   └── routes/
│
├── docker/
│   ├── nginx/
│   └── minecraft/
│
├── scripts/
│   ├── start.sh
│   ├── stop.sh
│   └── backup.sh
│
├── minecraft/       # 実際のワールドデータ
│   ├── world-001/
│   └── world-002/
│
├── backups/
└── compose.yaml
```



## 開発環境

- Laravel 13
- PHP 8.5
- Laravel Sail
- SQLite
- Tailwind CSS
- Alpine.js
- Docker

## 環境設定

dashboard/.env に以下を設定する。

```env
APP_NAME=MinecraftHub
APP_URL=http://localhost:8000
APP_PORT=8000
VITE_PORT=5174

DB_CONNECTION=sqlite
```

## ポート番号

| サービス | ポート |
|---|---:|
| Laravel | 8000 |
| Vite | 5174 |
| Minecraft | 25565 |
| BlueMap（予定） | 8100 |

## 開発環境の起動

```bash
cd dashboard
sail up -d
sail npm run dev
```

アクセス先：http://localhost:8000

## 開発環境の停止

```bash
sail down
```

## ポート番号変更時

.env の APP_PORT または VITE_PORT を変更した場合は、
コンテナを再作成する。

```bash
sail down
sail up -d
sail ps
```

APP_URL の変更だけでは公開ポートは変更されない。


# 環境構築手順

### 環境設定
`MinecraftHub` で実行
``` bash
# MinecraftHub(ルート)の環境変数
cp .env.example .env
# dashboard（Laravel）の環境変数
cp dashboard/.env.example dashboard/.env
```

### Composerの依存関係をインストール
`MinecraftHub/dashboard` で実行（`cd dashboard` で移動）
``` bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php84-composer:latest \
    composer install
```

### バックエンド（Sail）初期設定
`MinecraftHub/dashboard` で実行
``` bash
sail up -d

sail artisan key:generate

touch database/database.sqlite

sail artisan migrate
```

### フロントエンド（Vite）初期設定
`MinecraftHub/dashboard` で実行
``` bash
sail npm install
sail npm run dev
```

### Minecraftサーバーの起動
`MinecraftHub` で実行
``` bash
docker compose up -d

# Log
docker compose logs -f minecraft
```