<?php
/**
 * 本文用ショートコード
 *
 * [good_to_know title="..."]本文[/good_to_know]
 * [missing_crowds]本文[/missing_crowds]
 * [access_table]行: 区間 | 手段 | 時間 | 費用（1行1区間、| 区切り）[/access_table]
 */

if (!defined('ABSPATH')) {
    exit;
}

function restful_japan_shortcode_good_to_know($atts, $content = '') {
    $atts = shortcode_atts(array('title' => 'Good to know'), $atts, 'good_to_know');
    return '<aside class="goodToKnow"><h3 class="goodToKnow__title">' . esc_html($atts['title']) . '</h3>'
        . '<div class="goodToKnow__body">' . wpautop(do_shortcode($content)) . '</div></aside>';
}
add_shortcode('good_to_know', 'restful_japan_shortcode_good_to_know');

function restful_japan_shortcode_missing_crowds($atts, $content = '') {
    return '<aside class="goodToKnow goodToKnow--crowds"><h3 class="goodToKnow__title">Missing the crowds</h3>'
        . '<div class="goodToKnow__body">' . wpautop(do_shortcode($content)) . '</div></aside>';
}
add_shortcode('missing_crowds', 'restful_japan_shortcode_missing_crowds');

function restful_japan_shortcode_access_table($atts, $content = '') {
    $lines = array_filter(array_map('trim', explode("\n", strip_tags($content))));
    if (empty($lines)) {
        return '';
    }
    $rows = '';
    foreach ($lines as $line) {
        $cells = array_map('trim', explode('|', $line));
        $rows .= '<tr>';
        foreach ($cells as $cell) {
            $rows .= '<td>' . esc_html($cell) . '</td>';
        }
        $rows .= '</tr>';
    }
    return '<div class="accessTable"><table><thead><tr><th>Leg</th><th>How</th><th>Time</th><th>Cost</th></tr></thead><tbody>'
        . $rows . '</tbody></table></div>';
}
add_shortcode('access_table', 'restful_japan_shortcode_access_table');
