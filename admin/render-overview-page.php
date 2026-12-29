<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the list of posts that carry their own code.
 *
 * @return void
 */
function nuno_sarmento_ccj_render_overview_page() {
	$meta_keys = nuno_sarmento_ccj_get_meta_keys();
	$choices   = nuno_sarmento_ccj_get_choices( 'type' );
	$settings  = nuno_sarmento_ccj_get_settings();
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only picks a page of results.
	$paged = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;

	// One clause for all the fields. A clause for each would join the meta table once per field, which is very slow on busy sites.
	$meta_query = array(
		array(
			'key'         => array_values( $meta_keys ),
			'compare_key' => 'IN',
			'value'       => '',
			'compare'     => '!=',
		),
	);

	$query = new WP_Query(
		array(
			'post_type'      => array_values( get_post_types() ),
			'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'posts_per_page' => 30,
			'paged'          => $paged,
			'orderby'        => 'modified',
			'meta_query'     => $meta_query, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- One admin page, opened on demand.
		)
	);
	?>
	<div class="wrap ns-ccj-page">
		<h1><?php esc_html_e( 'Code on posts and pages', 'nuno-sarmento-custom-css-js' ); ?></h1>
		<p class="ns-ccj-intro"><?php esc_html_e( 'These posts and pages have their own code, added from the editor. Check that you recognise the authors: before version 2.0, anyone who could edit a post could add code to it.', 'nuno-sarmento-custom-css-js' ); ?></p>
		<p class="ns-ccj-intro">
			<?php esc_html_e( 'Custom post types can have their own code too, once you turn them on.', 'nuno-sarmento-custom-css-js' ); ?>
			<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=' . NUNO_SARMENTO_CCJ_POST_TYPE . '&page=nuno-sarmento-ccj-settings' ) ); ?>"><?php esc_html_e( 'Choose content types', 'nuno-sarmento-custom-css-js' ); ?></a>
		</p>
		<?php if ( ! $query->have_posts() ) : ?>
			<p class="ns-ccj-card"><?php esc_html_e( 'Nothing here yet. To add code to one post or page, open it in the editor and choose Custom CSS & JS.', 'nuno-sarmento-custom-css-js' ); ?></p>
		<?php else : ?>
			<div class="ns-ccj-table-scroll">
				<table class="widefat striped">
					<thead>
						<tr>
							<th scope="col"><?php esc_html_e( 'Title', 'nuno-sarmento-custom-css-js' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Content type', 'nuno-sarmento-custom-css-js' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Author', 'nuno-sarmento-custom-css-js' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Code', 'nuno-sarmento-custom-css-js' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Status', 'nuno-sarmento-custom-css-js' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Last changed', 'nuno-sarmento-custom-css-js' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $query->posts as $item ) : ?>
							<?php
							$title  = get_the_title( $item );
							$title  = '' === $title ? __( '(no title)', 'nuno-sarmento-custom-css-js' ) : $title;
							$link   = get_edit_post_link( $item );
							$author = get_the_author_meta( 'display_name', (int) $item->post_author );
							$status = get_post_status_object( $item->post_status );
							$object = get_post_type_object( $item->post_type );
							?>
							<tr>
								<td><?php echo $link ? '<a href="' . esc_url( $link ) . '"><strong>' . esc_html( $title ) . '</strong></a>' : esc_html( $title ); ?></td>
								<td><?php echo esc_html( $object ? $object->labels->singular_name : $item->post_type ); ?></td>
								<td><?php echo esc_html( '' === $author ? '—' : $author ); ?></td>
								<td>
									<?php
									foreach ( $meta_keys as $type => $meta_key ) {
										if ( '' !== trim( (string) get_post_meta( $item->ID, $meta_key, true ) ) ) {
											printf( '<span class="ns-ccj-type ns-ccj-type--%1$s">%2$s</span> ', esc_attr( $type ), esc_html( $choices[ $type ] ) );
										}
									}
									?>
								</td>
								<td>
									<?php
									echo esc_html( $status ? $status->label : $item->post_status );
									if ( ! in_array( $item->post_type, $settings['post_types'], true ) ) {
										echo ' ' . esc_html__( '(not output: this content type is off in Settings)', 'nuno-sarmento-custom-css-js' );
									}
									?>
								</td>
								<td><?php echo esc_html( (string) get_the_modified_date( '', $item ) ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
			<?php
			$links = paginate_links(
				array(
					'base'    => add_query_arg( 'paged', '%#%' ),
					'format'  => '',
					'current' => $paged,
					'total'   => $query->max_num_pages,
				)
			);
			if ( $links ) {
				echo '<div class="tablenav"><div class="tablenav-pages">' . wp_kses_post( $links ) . '</div></div>';
			}
			?>
		<?php endif; ?>
	</div>
	<?php
}
