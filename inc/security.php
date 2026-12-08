<?php
/**
 * テーマで行うセキュリティ対策
 *
 * サーバーやプラグインに依存しない対策だけをここに置く（テスト環境・本番に FTP デプロイで反映される）。
 * ログイン URL の変更・ログイン試行の制限・wp-config.php の設定・Basic 認証は、サーバー側やプラグインで行う。
 */

if (!defined('ABSPATH')) {
    exit;
}

/* ---------------------------------------------------------------------
 * 1. XML-RPC を止める（パスワード総当たり攻撃の入口になるため）
 * ------------------------------------------------------------------- */
add_filter('xmlrpc_enabled', '__return_false');
add_filter('xmlrpc_methods', '__return_empty_array'); // 認証不要のメソッド（pingback 等）も含めて全部止める

function restful_japan_remove_pingback_header($headers) {
    unset($headers['X-Pingback']);
    return $headers;
}
add_filter('wp_headers', 'restful_japan_remove_pingback_header');

remove_action('wp_head', 'rsd_link');

/* ---------------------------------------------------------------------
 * 2. ログイン用のユーザー名を外から見えなくする
 * ------------------------------------------------------------------- */

// ?author=1 → /author/ユーザー名/ への転送でユーザー名が分かるのを防ぐ
// （WordPress の正規化リダイレクトより先に、トップへ転送する）
function restful_japan_block_author_enumeration() {
    if (is_admin()) {
        return;
    }
    if (isset($_GET['author']) || is_author()) {
        wp_safe_redirect(home_url('/'), 301);
        exit;
    }
}
add_action('template_redirect', 'restful_japan_block_author_enumeration', 1);

// REST API のユーザー一覧・個別取得を、ログインしていない人には出さない
function restful_japan_hide_rest_users($endpoints) {
    if (is_user_logged_in()) {
        return $endpoints;
    }
    foreach (array_keys($endpoints) as $route) {
        if (0 === strpos($route, '/wp/v2/users')) {
            unset($endpoints[$route]);
        }
    }
    return $endpoints;
}
add_filter('rest_endpoints', 'restful_japan_hide_rest_users');

// サイトマップ（/wp-sitemap.xml）からユーザーを外す
function restful_japan_remove_user_sitemap($provider, $name) {
    return 'users' === $name ? false : $provider;
}
add_filter('wp_sitemaps_add_provider', 'restful_japan_remove_user_sitemap', 10, 2);

// oEmbed（他サイトへの埋め込み情報）から投稿者名を外す
function restful_japan_remove_oembed_author($data) {
    unset($data['author_name'], $data['author_url']);
    return $data;
}
add_filter('oembed_response_data', 'restful_japan_remove_oembed_author');

// ログイン失敗時に「ユーザー名が違う」「パスワードが違う」を区別しない
function restful_japan_generic_login_error() {
    return 'ユーザー名またはパスワードが正しくありません。';
}
add_filter('login_errors', 'restful_japan_generic_login_error');

/* ---------------------------------------------------------------------
 * 3. WordPress のバージョンを出さない
 * ------------------------------------------------------------------- */
remove_action('wp_head', 'wp_generator');
add_filter('the_generator', '__return_empty_string');

// コアの CSS / JS の ?ver=（WordPress のバージョンと同じ値）を消す。テーマやライブラリのバージョンは残す
function restful_japan_remove_wp_version_query($src) {
    global $wp_version;
    if ($src && false !== strpos($src, 'ver=' . $wp_version)) {
        $src = remove_query_arg('ver', $src);
    }
    return $src;
}
add_filter('style_loader_src', 'restful_japan_remove_wp_version_query', 9999);
add_filter('script_loader_src', 'restful_japan_remove_wp_version_query', 9999);

/* ---------------------------------------------------------------------
 * 4. セキュリティ用の HTTP ヘッダー（フロント・管理画面とも）
 *    HSTS（https の強制）は SSL の設定と合わせてサーバー側で行う
 *    CSP は外部 CDN（GSAP / Splide / Google Fonts）との調整が必要なので、まだ付けない
 * ------------------------------------------------------------------- */
function restful_japan_security_headers() {
    if (headers_sent()) {
        return;
    }
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
}
add_action('send_headers', 'restful_japan_security_headers');
add_action('admin_init', 'restful_japan_security_headers');
add_action('login_init', 'restful_japan_security_headers');
