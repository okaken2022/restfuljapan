<?php
/**
 * テンプレート用ヘルパー
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * テーマ内画像の URL を返す（エスケープ済み）
 *
 * 例: <img src="<?php echo restful_japan_img('top/kv.webp'); ?>" alt="">
 */
function restful_japan_img($path) {
    return esc_url(get_template_directory_uri() . '/img/' . ltrim($path, '/'));
}

/**
 * 固定ページのスラッグから URL を返す（エスケープ済み）。ページが無ければ home_url('/slug/')。
 */
function restful_japan_page_url($slug) {
    $page = get_page_by_path($slug);
    $url  = $page ? get_permalink($page) : home_url('/' . trim($slug, '/') . '/');
    return esc_url($url);
}

/**
 * 現在表示中のページが $slug かどうか（ナビの current 表示用）
 */
function restful_japan_is_current($slug) {
    return is_page($slug) || is_post_type_archive($slug) || is_singular($slug);
}

/**
 * post meta の取得（文字列）。未設定なら空文字。
 */
function restful_japan_meta($key, $post_id = null) {
    $value = get_post_meta($post_id ? $post_id : get_the_ID(), $key, true);
    return is_string($value) ? $value : '';
}

/**
 * post meta の繰り返し行を取得。未設定なら空配列。
 */
function restful_japan_meta_rows($key, $post_id = null) {
    $rows = get_post_meta($post_id ? $post_id : get_the_ID(), $key, true);
    return is_array($rows) ? $rows : array();
}

/**
 * スコアのドット表示（5個中 $score 個点灯＋数字）。
 * $tone: 'vermilion'（Quiet Score）または 'moss'（6軸）。
 */
function restful_japan_score_dots($score, $tone = 'moss') {
    $score = max(0, min(5, (int) $score));
    $dots = '';
    for ($i = 1; $i <= 5; $i++) {
        $dots .= '<span class="scoreDots__dot' . ($i <= $score ? ' is-on' : '') . '"></span>';
    }
    return '<span class="scoreDots scoreDots--' . esc_attr($tone) . '" role="img" aria-label="' . esc_attr($score . ' out of 5') . '">'
        . $dots . '<span class="scoreDots__num">' . esc_html($score) . '</span></span>';
}

/**
 * 写真プレースホルダー（自前写真が入るまでの撮影指示つき枠）。
 */
function restful_japan_photo_placeholder($note, $ratio = 'wide') {
    return '<div class="photoPlaceholder photoPlaceholder--' . esc_attr($ratio) . '" role="img" aria-label="Photo to be added">'
        . '<span class="photoPlaceholder__note">Your photo — ' . esc_html($note) . '</span></div>';
}

/**
 * アイキャッチ、無ければプレースホルダーを返す。
 */
function restful_japan_thumbnail_or_placeholder($note, $size = 'large', $ratio = 'wide') {
    if (has_post_thumbnail()) {
        return get_the_post_thumbnail(null, $size, array('class' => 'photoFrame__img', 'loading' => 'lazy'));
    }
    return restful_japan_photo_placeholder($note, $ratio);
}

/**
 * 本文の h2 から目次を作る（single-ryokan / single-trip / single-guide 用）。
 * 見出しに id が無ければ連番 id を付ける。
 */
function restful_japan_toc_and_content($content) {
    $toc = array();
    $index = 0;
    $content = preg_replace_callback('/<h2([^>]*)>(.*?)<\/h2>/is', function ($m) use (&$toc, &$index) {
        $index++;
        $id = 'sec-' . $index;
        $toc[] = array('id' => $id, 'label' => wp_strip_all_tags($m[2]));
        return '<h2 id="' . $id . '"' . $m[1] . '>' . $m[2] . '</h2>';
    }, $content);
    return array('toc' => $toc, 'content' => $content);
}

/**
 * アフィリエイト開示文（全記事共通）。
 */
function restful_japan_disclosure() {
    return '<p class="disclosure">This article contains affiliate links. Prices and availability change, so always check on the partner site before booking. Prices shown were checked on the date noted.</p>';
}

/**
 * エリア表示（area タクソノミーの先頭、無ければメタのエリア表示）。
 */
function restful_japan_area_label($post_id = null) {
    $post_id = $post_id ? $post_id : get_the_ID();
    $terms = get_the_terms($post_id, 'area');
    if ($terms && !is_wp_error($terms)) {
        return $terms[0]->name;
    }
    return restful_japan_meta('rj_area_label', $post_id);
}
