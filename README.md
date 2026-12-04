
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