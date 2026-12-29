<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders a labelled select for one snippet setting.
 *
 * @param string $name  Setting name, see nuno_sarmento_ccj_get_choices().
 * @param string $label Field label.
 * @param string $value Current value.
 * @return void
 */
function nuno_sarmento_ccj_render_select( $name, $label, $value ) {
	?>
	<p class="ns-ccj-field" data-ccj-field="<?php echo esc_attr( $name ); ?>">
		<label for="ns-ccj-<?php echo esc_attr( $name ); ?>"><?php echo esc_html( $label ); ?></label>
		<select id="ns-ccj-<?php echo esc_attr( $name ); ?>" name="ns_ccj[<?php echo esc_attr( $name ); ?>]">
			<?php foreach ( nuno_sarmento_ccj_get_choices( $name ) as $choice => $text ) : ?>
				<option value="<?php echo esc_attr( $choice ); ?>" <?php selected( $value, $choice ); ?>><?php echo esc_html( $text ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<?php
}
