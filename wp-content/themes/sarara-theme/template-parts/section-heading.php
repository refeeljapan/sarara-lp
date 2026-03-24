<?php
/**
 * セクション見出し（英字ラベル + 日本語）— CHARM ブロックと同系統のキッカー
 *
 * @package Sarara_Theme
 *
 * @param array $args {
 *     @type string $en             英字ラベル（例: CHARM, INTRO）。
 *     @type string $ja             日本語見出し（必要なら翻訳文字列内に <br> を含め可）。
 *     @type string $tag            ラッパー要素。h1|h2|h3|div|p。デフォルト h2。
 *     @type string $wrap_class     外側 div の class。空なら外側 div は出さない。
 *     @type string $heading_class  見出し要素に付与する class（必須に近い）。
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sec_heading_args = isset( $args ) && is_array( $args ) ? $args : array();

$h = wp_parse_args(
	$sec_heading_args,
	array(
		'en'             => '',
		'ja'             => '',
		'tag'            => 'h2',
		'wrap_class'     => '',
		'heading_class'  => 'sec-heading',
	)
);

$tag = strtolower( (string) $h['tag'] );
if ( ! in_array( $tag, array( 'h1', 'h2', 'h3', 'div', 'p' ), true ) ) {
	$tag = 'h2';
}

$allowed_ja = array(
	'br' => array(),
);

$open_wrap  = '' !== $h['wrap_class'];
$heading_cl = trim( (string) $h['heading_class'] );

if ( $open_wrap ) {
	echo '<div class="' . esc_attr( $h['wrap_class'] ) . '">';
}

printf( '<%s class="%s">', esc_attr( $tag ), esc_attr( $heading_cl ) );
echo '<span class="sec-heading__en en">' . esc_html( (string) $h['en'] ) . '</span>';
echo '<span class="sec-heading__ja ja">' . wp_kses( (string) $h['ja'], $allowed_ja ) . '</span>';
printf( '</%s>', esc_attr( $tag ) );

if ( $open_wrap ) {
	echo '</div>';
}
