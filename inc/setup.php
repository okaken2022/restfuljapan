<?php
/**
 * テーマの基本設定
 */

if (!defined('ABSPATH')) {
    exit;
}

// クラシックエディタ（Gutenberg 無効）
add_filter('use_block_editor_for_post', '__return_false', 10);
add_filter('use_block_editor_for_post_type', '__return_false', 10);

// フロントの管理バーを非表示
add_filter('show_admin_bar', '__return_false');

function restful_japan_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
}
add_action('after_setup_theme', 'restful_japan_setup');

// ブロックエディタ用 CSS をフロントから外す（クラシックテーマのため）
function restful_japan_dequeue_block_styles() {
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('global-styles');
    wp_dequeue_style('classic-theme-styles');
}
add_action('wp_enqueue_scripts', 'restful_japan_dequeue_block_styles', 100);

/**
 * グローバルナビの定義（header / footer 共通の唯一の定義元）
 *
 * ページを追加したらここに 1 行足す。
 *
 * @return array<int, array{label: string, slug: string}>
 */
function restful_japan_nav_items() {
    return array(
        array('label' => 'Ryokan & Onsen', 'slug' => 'ryokan'),
        array('label' => 'Small Trips', 'slug' => 'trips'),
        array('label' => 'Practical', 'slug' => 'practical'),
        array('label' => 'About', 'slug' => 'about'),
    );
}
