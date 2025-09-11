# contact-form
=======
# お問合せフォーム

## 環境構築

```bash
# コンテナをビルド＆起動
docker-compose up -d --build

# PHP コンテナで依存関係インストール
docker-compose exec php composer install

# 環境ファイルをコピー
cp src/.env.example src/.env

# アプリケーションキー生成
docker-compose exec php php artisan key:generate

# マイグレーション & シーディング
docker-compose exec php php artisan migrate --seed
```

## ダミーデータ（テスト用）
ログイン動作確認用に以下のダミーデータを使用できます。

- 名前: 山田 太郎
- メール: test@example.com
- パスワード: coachtech1106

## 使用技術(実行環境)
• PHP 8.2

• Laravel 12.27.1

• MySQL 8.0.26

• Nginx 1.21.1

• phpMyAdmin

## ER図
![ER図](er.png)

## URL
開発環境：http://localhost/


>>>>>>> 4e1a4c6 (Add README and ER diagram)
