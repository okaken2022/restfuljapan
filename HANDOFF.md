# Restful Japan テーマ 引き継ぎメモ

Claude Code で続きを作業するためのメモ。土台は wp-classic-theme-starter（規約は README.md / CLAUDE.md / docs/ を参照）。

## 構成

- テーマ名: Restful Japan / slug: restful_japan / 関数プレフィックス: restful_japan_
- クラシックテーマ（Gutenberg無効）。スタイルは sass/ → `npm run build` で css/style.css を生成（直接編集禁止）
- デザイントークンは sass/abstracts/_variables.scss（生成り #FAF7F0 / 墨 #232323 / 苔 #4A5D43 / 朱 #C73E2C は予約とQuiet Scoreのみ / メタ最小13px）
- 書体: Fraunces（見出し、640px以下はRegular 400）+ Source Sans 3（本文）+ Noto Serif/Sans JP（日本語版用に読み込み済み）

## 投稿タイプとタクソノミー（inc/post-types.php）

| 投稿タイプ | slug | 用途 |
|---|---|---|
| ryokan | /ryokan/ | 宿レビュー |
| trip | /trips/ | モデルコース |
| guide | /practical/ | 実用ガイド |

タクソノミー: area（共通）、ryokan_feature（Private bath / Tattoo OK / No car needed 等。比較表は slug `private-bath` と `tattoo-ok` を判定に使う）

## メタ項目（inc/meta-boxes.php、素のPHPメタボックス）

- ryokan: rj_name_ja / rj_area_label / rj_station / rj_price_from / rj_price_checked / rj_quiet_score / rj_quiet_note / rj_score_sleep・bath・food・ease・quiet・value / rj_limitations（カンマ区切り→⊖破線タグ）/ rj_booking_url / rj_rakuten_url / rj_from_tokyo / rj_stayed / rj_faq（繰り返し）
- trip: rj_total_time / rj_total_cost / rj_getting_around / rj_quietest_days / rj_timeline（time・title・body・move の繰り返し）/ rj_faq
- guide: rj_steps（title・body の繰り返し）/ rj_bring（1行1項目）/ rj_faq
- 取得は restful_japan_meta() / restful_japan_meta_rows()（inc/helpers.php）。繰り返し行は保存して開き直すと行が増える簡易方式

## テンプレート対応表

- front-page.php: ヒーロー（縦書き「静かに、休む」）/ Three ways to rest / タグリンク / Latest / By area / 理念文
- archive-ryokan.php: 絞り込みピル + Cards⇔Compare切替（初期Cards）。比較表は template-parts/compare-table.php（12列・ソート対応・640px以下は積み上げ）
- single-ryokan.php: 写真モザイク / AT A GLANCE（template-parts/at-a-glance.php）/ 目次自動生成 / Book this stay / FAQ / 著者 / 関連 / モバイル固定CTA
- archive-trip.php / single-trip.php: 4指標バー / タイムライン / MAKE IT TWO DAYS
- archive-guide.php / single-guide.php: 番号ステップ / What to bring / FAQ
- search.php / 404.php / page-about.php / taxonomy.php
- ショートコード（inc/shortcodes.php）: [good_to_know] [missing_crowds] [access_table]（1行「区間 | 手段 | 時間 | 費用」）

## JS（js/main.js）

initViewToggle（Cards/Compare切替）、initCompareSort（列ソート）、initTocHighlight（目次ハイライト）。スターター既存のモバイルナビ・fade-in もそのまま。GSAP/Splide は読み込み維持だが未使用に近い。

## 検証状態（2026-12-08）

- npm run build 成功（css/style.css 生成済み）
- npm run lint: stylelint 通過。php -l は実行環境に PHP が無く未実施（本番投入前に要確認）
- 実画面確認（375px / 1280px）は未実施。WordPress に入れてダミー記事3種で確認すること

## 残課題・要確認

1. 本番投入手順: テーマzipをアップロード→有効化→パーマリンク再保存（リライト更新）→area / ryokan_feature のターム登録→About固定ページ（slug: about）作成
2. 写真モザイクの小2枚はプレースホルダー固定。ギャラリー画像の割り当て仕様を決める（例: 添付画像の2・3枚目を使う）
3. 繰り返しメタボックスの「行追加」JS（現状は保存→開き直し方式）
4. 比較表の From Tokyo 列は rj_from_tokyo の自由入力。並び替えは文字列比較
5. Polylang: ヘッダーの言語切替は pll_the_languages() 呼び出し済み。日本語版のフォント切替（lang属性で Noto Serif JP を見出しに）は未実装
6. screenshot.png 未作成
7. スターター付属の template-parts/page-head.php 等と page.php / index.php は未使用だが残置
8. 検索のカテゴリタブ（デザインの All / Stays / Trips / Practical）は未実装（結果は全タイプ混在表示）
