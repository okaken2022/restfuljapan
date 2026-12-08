<?php
/**
 * カスタム投稿タイプ・タクソノミー
 *
 * 追加後は 管理画面 > 設定 > パーマリンク で「変更を保存」してリライトルールを更新する。
 */

if (!defined('ABSPATH')) {
    exit;
}

function restful_japan_register_post_types() {
    register_post_type('ryokan', array(
        'labels' => array(
            'name'          => 'Ryokan reviews',
            'singular_name' => 'Ryokan review',
            'add_new_item'  => 'Add ryokan review',
            'edit_item'     => 'Edit ryokan review',
            'all_items'     => 'All ryokan reviews',
        ),
        'public'        => true,
        'has_archive'   => true,
        'menu_position' => 5,
        'menu_icon'     => 'dashicons-admin-home',
        'rewrite'       => array('slug' => 'ryokan', 'with_front' => false),
        'supports'      => array('title', 'editor', 'thumbnail', 'excerpt', 'author'),
        'show_in_rest'  => false,
    ));

    register_post_type('trip', array(
        'labels' => array(
            'name'          => 'Small trips',
            'singular_name' => 'Small trip',
            'add_new_item'  => 'Add small trip',
            'edit_item'     => 'Edit small trip',
            'all_items'     => 'All small trips',
        ),
        'public'        => true,
        'has_archive'   => true,
        'menu_position' => 6,
        'menu_icon'     => 'dashicons-location-alt',
        'rewrite'       => array('slug' => 'trips', 'with_front' => false),
        'supports'      => array('title', 'editor', 'thumbnail', 'excerpt', 'author'),
        'show_in_rest'  => false,
    ));

    register_post_type('guide', array(
        'labels' => array(
            'name'          => 'Practical guides',
            'singular_name' => 'Practical guide',
            'add_new_item'  => 'Add practical guide',
            'edit_item'     => 'Edit practical guide',
            'all_items'     => 'All practical guides',
        ),
        'public'        => true,
        'has_archive'   => true,
        'menu_position' => 7,
        'menu_icon'     => 'dashicons-book-alt',
        'rewrite'       => array('slug' => 'practical', 'with_front' => false),
        'supports'      => array('title', 'editor', 'thumbnail', 'excerpt', 'author'),
        'show_in_rest'  => false,
    ));

    register_taxonomy('area', array('ryokan', 'trip', 'guide'), array(
        'labels' => array(
            'name'          => 'Areas',
            'singular_name' => 'Area',
        ),
        'public'            => true,
        'hierarchical'      => true,
        'show_admin_column' => true,
        'rewrite'           => array('slug' => 'area', 'with_front' => false),
    ));

    register_taxonomy('ryokan_feature', array('ryokan'), array(
        'labels' => array(
            'name'          => 'Features',
            'singular_name' => 'Feature',
        ),
        'public'            => true,
        'hierarchical'      => false,
        'show_admin_column' => true,
        'rewrite'           => array('slug' => 'feature', 'with_front' => false),
    ));
}
add_action('init', 'restful_japan_register_post_types');
