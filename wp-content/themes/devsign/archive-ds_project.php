<?php
/**
 * Our Work: all projects with a filter by type.
 *
 * @package Devsign
 */

get_header();
devsign_page_hero( array( 'badge' => devsign_option( 'work_eyebrow' ), 'icon' => devsign_option( 'work_icon' ), 'title' => devsign_option( 'work_heading' ), 'text' => devsign_option( 'work_text' ) ) );

// The filter follows the types in use and appears as soon as there is something to choose.
$devsign_kinds = array();
foreach ( $GLOBALS['wp_query']->posts as $devsign_project ) {
	$devsign_kind = trim( (string) devsign_meta( 'kind', $devsign_project->ID ) );
	if ( '' !== $devsign_kind ) {
		$devsign_kinds[ sanitize_title( $devsign_kind ) ] = $devsign_kind;
	}
}
?>
<section class="section work" aria-label="<?php esc_attr_e( 'Projects', 'devsign' ); ?>">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<?php if ( count( $devsign_kinds ) > 1 ) : ?>
				<div class="work__filter" role="group" aria-label="<?php esc_attr_e( 'Filter projects', 'devsign' ); ?>">
					<button type="button" data-work-filter="" aria-pressed="true"><?php echo esc_html( devsign_option( 'work_all' ) ); ?></button>
					<?php foreach ( $devsign_kinds as $devsign_slug => $devsign_kind ) : ?>
						<button type="button" data-work-filter="<?php echo esc_attr( $devsign_slug ); ?>" aria-pressed="false"><?php echo esc_html( $devsign_kind ); ?></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<div class="work__grid work__grid--lead">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/project-card', null, array( 'heading' => 'h2' ) );
				endwhile;
				?>
			</div>
		<?php else : ?>
			<div class="empty-state"><p><?php echo devsign_kses( devsign_option( 'work_empty' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p></div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
