<?php
/**
 * Buy / Sell Split block render.
 *
 * @package ekatkova
 *
 * @var array    $block      Block settings and attributes.
 * @var string   $content    Inner HTML.
 * @var bool     $is_preview Preview flag.
 * @var int      $post_id    Post ID.
 */

defined( 'ABSPATH' ) || exit;

$id = 'buy-sell-split-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

$classes = 'section buy-sell-split';
if ( ! empty( $block['className'] ) ) {
	$classes .= ' ' . $block['className'];
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $classes ) );

/**
 * Render one split column.
 *
 * @param string $num        Column number label.
 * @param string $title      Column title (allows em).
 * @param string $body       Column body.
 * @param string $list_field Repeater field name.
 * @param string $cta_label  CTA label.
 * @param string $cta_url    CTA URL.
 */
$ekatkova_render_split_col = function ( $num, $title, $body, $list_field, $cta_label, $cta_url ) {
	$tag   = $cta_url ? 'a' : 'div';
	$attrs = $cta_url ? ' href="' . esc_url( $cta_url ) . '"' : '';
	?>
	<<?php echo esc_html( $tag ); ?> class="split__col"<?php echo $attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<?php if ( $num ) : ?>
			<span class="split__num"><?php echo esc_html( $num ); ?></span>
		<?php endif; ?>
		<?php if ( $title ) : ?>
			<h3 class="split__title"><?php echo ekatkova_render_title( $title ); ?></h3>
		<?php endif; ?>
		<?php if ( $body ) : ?>
			<p class="split__body"><?php echo ekatkova_render_text( $body ); ?></p>
		<?php endif; ?>
		<?php if ( have_rows( $list_field ) ) : ?>
			<ul class="split__list">
				<?php
				while ( have_rows( $list_field ) ) :
					the_row();
					$item = (string) get_sub_field( 'item' );
					if ( ! $item ) {
						continue;
					}
					?>
					<li><?php echo ekatkova_render_text( $item ); ?></li>
				<?php endwhile; ?>
			</ul>
		<?php endif; ?>
		<?php if ( $cta_label ) : ?>
			<span class="split__cta text-link"><?php echo esc_html( $cta_label ); ?></span>
		<?php endif; ?>
	</<?php echo esc_html( $tag ); ?>>
	<?php
};
?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="container">
		<div class="split">
			<?php
			$ekatkova_render_split_col(
				'01',
				(string) get_field( 'buy_title' ),
				(string) get_field( 'buy_body' ),
				'buy_list',
				(string) get_field( 'buy_cta_label' ),
				(string) get_field( 'buy_cta_url' )
			);
			$ekatkova_render_split_col(
				'02',
				(string) get_field( 'sell_title' ),
				(string) get_field( 'sell_body' ),
				'sell_list',
				(string) get_field( 'sell_cta_label' ),
				(string) get_field( 'sell_cta_url' )
			);
			?>
		</div>
	</div>
</section>
