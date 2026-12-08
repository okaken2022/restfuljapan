<?php
/**
 * メタボックス（宿レビュー / モデルコース / 実用ガイド）
 *
 * 値は post meta に保存する。繰り返し項目は配列として保存する。
 * 取得は restful_japan_meta() / restful_japan_meta_rows() を使う（inc/helpers.php）。
 */

if (!defined('ABSPATH')) {
    exit;
}

function restful_japan_score_fields() {
    return array(
        'sleep' => 'Sleep',
        'bath'  => 'Bath',
        'food'  => 'Food',
        'ease'  => 'Ease',
        'quiet' => 'Quiet',
        'value' => 'Value',
    );
}

function restful_japan_add_meta_boxes() {
    add_meta_box('rj_ryokan', 'Ryokan data', 'restful_japan_ryokan_box', 'ryokan', 'normal', 'high');
    add_meta_box('rj_trip', 'Trip data', 'restful_japan_trip_box', 'trip', 'normal', 'high');
    add_meta_box('rj_guide', 'Guide data', 'restful_japan_guide_box', 'guide', 'normal', 'high');
    add_meta_box('rj_faq', 'FAQ', 'restful_japan_faq_box', array('ryokan', 'trip', 'guide'), 'normal', 'default');
}
add_action('add_meta_boxes', 'restful_japan_add_meta_boxes');

function restful_japan_field($post, $key, $label, $type = 'text', $hint = '') {
    $value = get_post_meta($post->ID, $key, true);
    echo '<p><label for="' . esc_attr($key) . '"><strong>' . esc_html($label) . '</strong></label><br>';
    if ('textarea' === $type) {
        echo '<textarea id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" rows="3" style="width:100%">' . esc_textarea($value) . '</textarea>';
    } elseif ('number' === $type) {
        echo '<input type="number" min="1" max="5" step="1" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" value="' . esc_attr($value) . '" style="width:80px">';
    } elseif ('date' === $type) {
        echo '<input type="date" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" value="' . esc_attr($value) . '">';
    } else {
        echo '<input type="text" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" value="' . esc_attr($value) . '" style="width:100%">';
    }
    if ('' !== $hint) {
        echo '<span class="description">' . esc_html($hint) . '</span>';
    }
    echo '</p>';
}

function restful_japan_repeat_rows($post, $key, $columns, $add_label) {
    $rows = get_post_meta($post->ID, $key, true);
    if (!is_array($rows) || empty($rows)) {
        $rows = array(array());
    }
    echo '<div class="rj-rows" data-key="' . esc_attr($key) . '">';
    foreach ($rows as $i => $row) {
        echo '<fieldset style="border:1px solid #ddd;padding:8px;margin-bottom:8px">';
        foreach ($columns as $col => $label) {
            $val = isset($row[$col]) ? $row[$col] : '';
            echo '<p><label><strong>' . esc_html($label) . '</strong></label><br>';
            echo '<input type="text" name="' . esc_attr($key) . '[' . esc_attr($i) . '][' . esc_attr($col) . ']" value="' . esc_attr($val) . '" style="width:100%"></p>';
        }
        echo '</fieldset>';
    }
    echo '</div>';
    echo '<p class="description">' . esc_html($add_label) . ' Rows with all fields empty are ignored. Add more rows by saving and reopening.</p>';
}

function restful_japan_ryokan_box($post) {
    wp_nonce_field('rj_save_meta', 'rj_meta_nonce');
    restful_japan_field($post, 'rj_name_ja', '宿名（日本語）');
    restful_japan_field($post, 'rj_area_label', 'Area label', 'text', 'e.g. Yugawara, Kanagawa');
    restful_japan_field($post, 'rj_station', 'Nearest station');
    restful_japan_field($post, 'rj_price_from', 'Price from (per person, dinner & breakfast)', 'text', 'e.g. ¥19,000');
    restful_japan_field($post, 'rj_price_checked', 'Price checked', 'date');
    restful_japan_field($post, 'rj_quiet_score', 'Quiet Score (1-5)', 'number');
    restful_japan_field($post, 'rj_quiet_note', 'Quiet note (one sentence)', 'textarea');
    foreach (restful_japan_score_fields() as $key => $label) {
        restful_japan_field($post, 'rj_score_' . $key, $label . ' (1-5)', 'number');
    }
    restful_japan_field($post, 'rj_limitations', 'Limitations (comma separated)', 'text', 'Shown as dashed tags with a minus icon.');
    restful_japan_field($post, 'rj_booking_url', 'Booking.com URL');
    restful_japan_field($post, 'rj_rakuten_url', 'Rakuten Travel URL');
    restful_japan_field($post, 'rj_from_tokyo', 'From Tokyo', 'text', 'e.g. 90 min by train');
    restful_japan_field($post, 'rj_stayed', 'Stayed', 'text', 'e.g. January 2027');
}

function restful_japan_trip_box($post) {
    wp_nonce_field('rj_save_meta', 'rj_meta_nonce');
    restful_japan_field($post, 'rj_total_time', 'TOTAL TIME', 'text', 'e.g. 9h 30m');
    restful_japan_field($post, 'rj_total_cost', 'TOTAL COST', 'text', 'e.g. ¥6,200');
    restful_japan_field($post, 'rj_getting_around', 'GETTING AROUND', 'text', 'e.g. Train + walking');
    restful_japan_field($post, 'rj_quietest_days', 'QUIETEST DAYS', 'text', 'e.g. Tue–Thu');
    echo '<h4>Timeline</h4>';
    restful_japan_repeat_rows($post, 'rj_timeline', array(
        'time'  => 'Time (e.g. 7:12)',
        'title' => 'Title',
        'body'  => 'Body',
        'move'  => 'Move / cost note',
    ), 'Timeline rows.');
}

function restful_japan_guide_box($post) {
    wp_nonce_field('rj_save_meta', 'rj_meta_nonce');
    echo '<h4>Steps</h4>';
    restful_japan_repeat_rows($post, 'rj_steps', array(
        'title' => 'Step title',
        'body'  => 'Step body',
    ), 'Step rows.');
    restful_japan_field($post, 'rj_bring', 'What to bring (one per line)', 'textarea');
}

function restful_japan_faq_box($post) {
    restful_japan_repeat_rows($post, 'rj_faq', array(
        'q' => 'Question',
        'a' => 'Answer',
    ), 'FAQ rows.');
}

function restful_japan_sanitize_rows($input, $columns) {
    $rows = array();
    if (!is_array($input)) {
        return $rows;
    }
    foreach ($input as $row) {
        if (!is_array($row)) {
            continue;
        }
        $clean = array();
        $empty = true;
        foreach ($columns as $col) {
            $val = isset($row[$col]) ? sanitize_text_field(wp_unslash($row[$col])) : '';
            $clean[$col] = $val;
            if ('' !== $val) {
                $empty = false;
            }
        }
        if (!$empty) {
            $rows[] = $clean;
        }
    }
    return $rows;
}

function restful_japan_save_meta($post_id) {
    if (!isset($_POST['rj_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['rj_meta_nonce'])), 'rj_save_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $text_keys = array(
        'rj_name_ja', 'rj_area_label', 'rj_station', 'rj_price_from', 'rj_price_checked',
        'rj_quiet_note', 'rj_limitations', 'rj_booking_url', 'rj_rakuten_url',
        'rj_from_tokyo', 'rj_stayed', 'rj_total_time', 'rj_total_cost',
        'rj_getting_around', 'rj_quietest_days',
    );
    foreach ($text_keys as $key) {
        if (isset($_POST[$key])) {
            $value = sanitize_text_field(wp_unslash($_POST[$key]));
            if ('rj_booking_url' === $key || 'rj_rakuten_url' === $key) {
                $value = esc_url_raw($value);
            }
            update_post_meta($post_id, $key, $value);
        }
    }
    if (isset($_POST['rj_bring'])) {
        update_post_meta($post_id, 'rj_bring', sanitize_textarea_field(wp_unslash($_POST['rj_bring'])));
    }
    $score_keys = array('rj_quiet_score');
    foreach (array_keys(restful_japan_score_fields()) as $axis) {
        $score_keys[] = 'rj_score_' . $axis;
    }
    foreach ($score_keys as $key) {
        if (isset($_POST[$key])) {
            $value = max(1, min(5, (int) $_POST[$key]));
            update_post_meta($post_id, $key, $value);
        }
    }
    if (isset($_POST['rj_timeline'])) {
        update_post_meta($post_id, 'rj_timeline', restful_japan_sanitize_rows(wp_unslash($_POST['rj_timeline']), array('time', 'title', 'body', 'move')));
    }
    if (isset($_POST['rj_steps'])) {
        update_post_meta($post_id, 'rj_steps', restful_japan_sanitize_rows(wp_unslash($_POST['rj_steps']), array('title', 'body')));
    }
    if (isset($_POST['rj_faq'])) {
        update_post_meta($post_id, 'rj_faq', restful_japan_sanitize_rows(wp_unslash($_POST['rj_faq']), array('q', 'a')));
    }
}
add_action('save_post', 'restful_japan_save_meta');
