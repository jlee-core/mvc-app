# 概要
MVC構造を理解するためのプロジェクト

## ディレクトリ構成（最小構成）
```bash
mvc-app/
├── models/
│   └── UserModel.php
├── controllers/
│   └── UserController.php
├── views/
│   ├── templates/
│   │   ├── header.php
│   │   └── footer.php
│   └── user/
│       └── list.php
├── public/
│   └── index.php
└── config/
    └── db.php
```

## 動作確認
```bash
php -S localhost:8000 -t public
```