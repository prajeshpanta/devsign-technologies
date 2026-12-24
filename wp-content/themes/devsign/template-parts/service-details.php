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
$email    = devsign_option( 'email' );
?>
<?php if ( $content || devsign_meta( 'intro_heading' ) ) : ?>
	<section class="section svc-intro">
		<div class="container svc-intro__grid">
			<div class="svc-intro__head">
				<?php
				devsign_section_eyebrow( 'svc_intro' );
				$heading( devsign_meta( 'intro_heading' ) );
				?>
			</div>
			<div class="svc-intro__body">
				<div class="entry-content"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- filtered post content. ?></div>
				<?php if ( $fit ) : ?>
					<div class="svc-fit">
						<h3 class="svc-fit__title"><?php echo esc_html( devsign_option( 'svc_fit_title' ) ); ?></h3>
						<ul>
							<?php foreach ( $fit as $row ) : ?>
								<li><?php echo devsign_icon( 'line-circle-check', '', 2 ) . esc_html( $row['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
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
			<div class="section-head section-head--center"><div>
				<?php
				devsign_section_eyebrow( 'svc_features' );
				$heading( devsign_meta( 'features_heading' ) );
				?>
			</div></div>
			<ul class="svc-grid">
				<?php foreach ( $features as $row ) : ?>
					<li class="svc-cell">
						<span class="svc-cell__icon"><?php echo devsign_icon( $row['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<h3 class="svc-cell__title"><?php echo esc_html( $row['title'] ); ?></h3>
						<p><?php echo devsign_kses( $row['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<?php if ( $changes ) : ?>
	<section class="section section--tint svc-changes">
		<div class="container">
			<div class="section-head section-head--center"><div>
				<?php
				devsign_section_eyebrow( 'svc_changes' );
				$heading( devsign_meta( 'changes_heading' ) );
				?>
			</div></div>
			<div class="compare" style="--rows:<?php echo count( $changes ) + 1; ?>">
				<div class="compare__side">
					<h3 class="compare__title"><?php echo esc_html( devsign_option( 'svc_before' ) ); ?></h3>
					<ul>
						<?php foreach ( $changes as $row ) : ?>
							<li><?php echo esc_html( $row['before'] ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
				<div class="compare__side compare__side--after">
					<h3 class="compare__title"><?php echo esc_html( devsign_option( 'svc_after' ) ); ?></h3>
					<ul>
						<?php foreach ( $changes as $row ) : ?>
							<li><?php echo esc_html( $row['after'] ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( $receive || $tech ) : ?>
	<section class="section svc-receive">
		<div class="container svc-receive__grid">
			<div>
				<div>
					<?php
					devsign_section_eyebrow( 'svc_receive' );
					$heading( devsign_option( 'svc_receive_heading' ) );
					?>
				</div>
				<ol class="svc-list">
					<?php foreach ( $receive as $row ) : ?>
						<li><?php echo esc_html( $row['text'] ); ?></li>
					<?php endforeach; ?>
				</ol>
			</div>
			<?php if ( $tech ) : ?>
				<div class="svc-tech">
					<h3 class="svc-tech__title"><?php echo esc_html( devsign_option( 'svc_tech_title' ) ); ?></h3>
					<ul>
						<?php
						$logos = array();
						foreach ( devsign_items( 'ds_tech' ) as $item ) {
							$logos[ strtolower( $item->post_title ) ] = $item;
						}
						foreach ( $tech as $name ) :
							$item = isset( $logos[ strtolower( $name ) ] ) ? $logos[ strtolower( $name ) ] : null;
							?>
							<li><?php echo $item ? '<span class="svc-tech__logo">' . devsign_logo_image( $item ) . '</span>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $name ); ?></span></li>
						<?php endforeach; ?>
					</ul>
					<?php devsign_button( devsign_option( 'services_label1' ), devsign_meeting_url(), array( 'class' => 'btn--brand' ) ); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( $faqs ) : ?>
	<section class="section faq svc-faq" id="faq">
		<div class="container faq__grid">
			<div class="faq__intro">
				<?php
				devsign_section_eyebrow( 'faq' );
				$heading( devsign_option( 'svc_faq_heading' ) );
				?>
				<div class="faq__text"><?php echo devsign_kses( devsign_option( 'svc_faq_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				<p class="faq__note"><?php echo esc_html( devsign_option( 'faq_note' ) ); ?></p>
				<?php devsign_button( devsign_option( 'faq_label' ), $email ? 'mailto:' . $email : devsign_meeting_url(), array( 'class' => 'btn--line' ) ); ?>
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
