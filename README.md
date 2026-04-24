# 概要
MVC構造を理解するためのプロジェクト

## ディレクトリ構成（最小構成）
```bash
mvc-app/
├── controllers/
│   └── ProductController.php
├── models/
│   └── Product.php
├── views/
│   └── product-list.php
├── public/
│   └── index.php
```

## 動作確認
```bash
php -S localhost:8000 -t public
```