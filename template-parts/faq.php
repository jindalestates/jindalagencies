<?php
/**
 * FAQ accordion.
 *
 * @package jindal
 */
?>
<div class="faq__list">
	<?php foreach ( jindal_faqs() as $i => $f ) : ?>
		<details<?php echo 0 === $i ? ' open' : ''; ?>>
			<summary><?php echo esc_html( $f[0] ); ?> <?php echo jindal_icon( 'plus' ); ?></summary>
			<p><?php echo esc_html( $f[1] ); ?></p>
		</details>
	<?php endforeach; ?>
</div>
