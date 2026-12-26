<?php
/**
 * The body of a service page: overview, what is included, before and after, results, questions.
 * Each part is hidden while its fields are empty.
 *
 * @package Devsign
 */

$content  = $args['content'];
$rows     = static function ( $key ) {
	return array_filter( (array) devsign_meta( $key ) );
};
$heading  = static function ( $text, $class = '' ) {
	echo $text ? '<h2 class="headline ' . esc_attr( $class ) . '">' . devsign_heading( $text ) . '</h2>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput
};
$fit      = $rows( 'fit' );
$features = $rows( 'features' );
$changes  = $rows( 'changes' );
$receive  = $rows( 'deliverables' );
$tech     = array_filter( array_map( 'trim', explode( ',', (string) devsign_meta( 'tech' ) ) ) );
$faqs     = $rows( 'faqs' );
// Drawn by hand, so it looks like a pen mark.
$tick = '<svg class="pen-tick" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.6 13.2c1.900 1.300 3.500 3.200 4.900 5.700C11.400 12.800 15.300 7.900 21 4.300"/></svg>';
?>
<?php if ( $content || devsign_meta( 'intro_heading' ) ) : ?>
	<section class="section svc-intro">
		<div class="container svc-intro__grid">
			<div class="svc-intro__art"><?php echo devsign_service_art( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<div class="svc-intro__body">
				<?php
				devsign_label( devsign_option( 'svc_intro_eyebrow' ), devsign_option( 'svc_intro_icon' ) );
				$heading( devsign_meta( 'intro_heading' ) );
				?>
				<div class="entry-content"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- filtered post content. ?></div>
				<?php if ( $fit ) : ?>
					<div class="svc-fit">
						<h3 class="svc-fit__title"><?php echo esc_html( devsign_option( 'svc_fit_title' ) ); ?></h3>
						<ul>
							<?php foreach ( $fit as $row ) : ?>
								<li><?php echo $tick . esc_html( $row['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( $features ) : ?>
	<section class="section svc-features">
		<div class="container">
			<div class="section-head">
				<?php
				devsign_label( devsign_option( 'svc_features_eyebrow' ), devsign_option( 'svc_features_icon' ) );
				$heading( devsign_meta( 'features_heading' ) );
				?>
			</div>
			<ul class="svc-grid">
				<?php foreach ( $features as $row ) : ?>
					<li class="svc-cell">
						<span class="svc-cell__icon" aria-hidden="true"><?php echo devsign_icon( $row['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<h3 class="svc-cell__title"><?php echo esc_html( $row['title'] ); ?></h3>
						<p><?php echo devsign_kses( $row['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<?php if ( $changes ) : ?>
	<section class="svc-changes">
		<div class="panel__inner svc-changes__grid">
			<div class="svc-changes__head">
				<?php
				devsign_label( devsign_option( 'svc_changes_eyebrow' ), devsign_option( 'svc_changes_icon' ) );
				$heading( devsign_meta( 'changes_heading' ) );
				?>
			</div>
			<div class="shift">
				<p class="shift__titles" aria-hidden="true"><span><?php echo esc_html( devsign_option( 'svc_before' ) ); ?></span><span><?php echo esc_html( devsign_option( 'svc_after' ) ); ?></span></p>
				<ul>
					<?php foreach ( $changes as $row ) : ?>
						<li class="shift__row">
							<p class="shift__before"><span class="screen-reader-text"><?php echo esc_html( devsign_option( 'svc_before' ) ); ?>: </span><s><?php echo esc_html( $row['before'] ); ?></s></p>
							<?php echo devsign_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<p class="shift__after"><span class="screen-reader-text"><?php echo esc_html( devsign_option( 'svc_after' ) ); ?>: </span><?php echo esc_html( $row['after'] ); ?></p>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( $receive || $tech ) : ?>
	<section class="section svc-receive">
		<div class="container svc-receive__grid<?php echo $receive ? '' : ' svc-receive__grid--single'; ?>">
			<div class="svc-receive__copy">
				<?php
				devsign_label( devsign_option( 'svc_receive_eyebrow' ), devsign_option( 'svc_receive_icon' ) );
				$heading( devsign_option( 'svc_receive_heading' ) );
				if ( $tech ) :
					$logos = array();
					foreach ( devsign_items( 'ds_tech' ) as $item ) {
						$logos[ strtolower( $item->post_title ) ] = $item;
					}
					?>
					<h3 class="svc-tech__title"><?php echo esc_html( devsign_option( 'svc_tech_title' ) ); ?></h3>
					<ul class="svc-tech">
						<?php
						foreach ( $tech as $name ) :
							$item = isset( $logos[ strtolower( $name ) ] ) ? $logos[ strtolower( $name ) ] : null;
							?>
							<li><?php echo $item ? '<span class="svc-tech__logo">' . devsign_logo_image( $item ) . '</span>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $name ); ?></span></li>
						<?php endforeach; ?>
					</ul>
					<?php
				endif;
				devsign_button( devsign_option( 'services_label1' ), devsign_meeting_url(), array( 'class' => 'btn--brand', 'icon' => 'arrow-up-right' ) );
				?>
			</div>
			<?php if ( $receive ) : ?>
				<div class="sheet">
					<div class="sheet__paper">
						<p class="sheet__title"><?php the_title(); ?></p>
						<ul>
							<?php foreach ( $receive as $row ) : ?>
								<li><span class="sheet__box" aria-hidden="true"><?php echo $tick; // phpcs:ignore WordPress.Security.EscapeOutput ?></span><?php echo esc_html( $row['text'] ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( $faqs ) : ?>
	<section class="section faq svc-faq" id="faq">
		<div class="container">
			<div class="section-head section-head--center">
				<?php
				devsign_label( devsign_option( 'faq_eyebrow' ), devsign_option( 'faq_icon' ) );
				$heading( devsign_option( 'svc_faq_heading' ) );
				?>
				<div class="section-head__text"><?php echo devsign_kses( devsign_option( 'svc_faq_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			</div>
			<?php
			devsign_accordion(
				array_map(
					static function ( $row ) {
						return array( $row['question'], $row['answer'] );
					},
					array_values( $faqs )
				)
			);
			?>
		</div>
	</section>
<?php endif; ?>
