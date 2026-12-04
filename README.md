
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