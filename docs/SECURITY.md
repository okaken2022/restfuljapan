# セキュリティ対策

テーマでできることは `inc/security.php` に入れてある（git → FTP デプロイで各環境に反映）。
サーバー・プラグイン・`wp-config.php` に関わるものは、環境ごとに手で設定する。

## テーマで対策済み（inc/security.php）

| 対策 | 内容 | 確認方法 |
|---|---|---|
| XML-RPC を停止 | `xmlrpc_enabled` / `xmlrpc_methods` を空に、`X-Pingback` ヘッダーと RSD リンクを削除 | `pingback.ping` が「does not exist」になる |
| ユーザー名を隠す | `?author=1` と `/author/〇〇/` をトップへ 301、REST API の `/wp/v2/users` を未ログイン時は 404、サイトマップと oEmbed から投稿者を除外 | `/wp-json/wp/v2/users` が 404 |
| ログインエラーを共通化 | ユーザー名違い・パスワード違いを区別しない文言に | ログイン画面で誤入力 |
| バージョンを隠す | `<meta name="generator">` を削除、コアの CSS/JS の `?ver=〈WPのバージョン〉` を削除（テーマのファイルは残す） | ソースに WordPress のバージョンが出ない |
| HTTP ヘッダー | `X-Content-Type-Options: nosniff` / `X-Frame-Options: SAMEORIGIN` / `Referrer-Policy` / `Permissions-Policy` | `curl -I` で確認 |

まだ付けていないもの

- **CSP（Content-Security-Policy）**：GSAP・Splide・Google Fonts の CDN を許可する設定が必要。公開前に `Content-Security-Policy-Report-Only` で試してから入れる
- **HSTS**：SSL の設定と合わせてサーバー側で入れる（テーマで送ると http の環境で困るため）

## テスト環境・本番で行うこと（移行後）

WPvivid などで移行したあと、それぞれの環境で行う。

- [ ] **Basic 認証**（テスト環境）：サーバーの管理画面で、移行の前にかけておく。完成前のサイトの公開・検索エンジンへの登録を防ぐ
- [ ] **検索エンジンにインデックスさせない**（テスト環境）：設定 > 表示設定 > 「検索エンジンがサイトをインデックスしないようにする」
- [ ] **移行用プラグイン（WPvivid など）のバックアップを削除**：移行元・移行先の両方。`wp-content` 内に残ると、サイトのデータ一式を URL で取得されるおそれがある
- [ ] **ログイン保護のプラグイン**（SiteGuard WP Plugin など）：ログイン URL の変更、画像認証、ログイン試行の制限。`.htaccess` を書き換えるので、移行の後に入れる
- [ ] **wp-config.php**
  - `define('DISALLOW_FILE_EDIT', true);`（管理画面からテーマ・プラグインを編集できなくする）
  - `define('WP_DEBUG', false);`
  - 認証用キー（SALT）が環境ごとに別の値になっていること
- [ ] **管理者アカウント**：推測しやすいユーザー名（admin、サイト名など）を使わない。パスワードは長いランダムなものに
- [ ] **不要なプラグイン・テーマを削除**（無効化だけでなく削除）
- [ ] **PHP・WordPress・プラグインを最新に**
