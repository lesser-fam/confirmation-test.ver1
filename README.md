＃アプリケーション名
Contact Form ~FashonablyLate~


＃＃機能一覧
・お問い合わせ登録
・ユーザ登録
・ログイン
・管理画面（一覧表示／詳細表示／検索／削除）


＃＃環境構築

Dockerビルド
・git clone　git@github.com:lesser-fam/confirmation-test.ver1.git
・docker-compose up -d --build


Laravel環境構築
・docker-compose exec php bash
・composer install
・cp .env.example .env
・php artisan key:generate
・php artisan migrate --seed


開発環境
・お問い合わせ画面   http://localhost/
・ユーザー登録       http://localhost/register
・phpMyAdmin        http://localhost:8080



＃＃使用技術
・PHP:8.4.13
・laravel:8.75
・mysql:8.0.26
・nginx:1.21.1




＃＃ER図
![ER図](./docs/erd.png)