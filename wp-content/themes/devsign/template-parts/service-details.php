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
			<div class="svc-intro__head" data-reveal>
				<?php
				devsign_eyebrow( devsign_option( 'svc_intro_eyebrow' ), devsign_option( 'svc_intro_icon' ) );
				$heading( devsign_meta( 'intro_heading' ) );
				?>
			</div>
			<div class="svc-intro__body" data-reveal>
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
			<div class="section-head section-head--center" data-reveal><div>
				<?php
				devsign_eyebrow( devsign_option( 'svc_features_eyebrow' ), devsign_option( 'svc_features_icon' ) );
				$heading( devsign_meta( 'features_heading' ) );
				?>
			</div></div>
			<ul class="svc-grid" data-reveal>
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
	<section class="panel svc-changes">
		<div class="panel__inner">
			<div class="section-head section-head--center" data-reveal><div>
				<?php
				devsign_eyebrow( devsign_option( 'svc_changes_eyebrow' ), devsign_option( 'svc_changes_icon' ) );
				$heading( devsign_meta( 'changes_heading' ) );
				?>
			</div></div>
			<div class="compare" style="--rows:<?php echo count( $changes ) + 1; ?>" data-reveal>
				<div class="compare__side">
					<h3 class="compare__title"><?php echo esc_html( devsign_option( 'svc_before' ) ); ?></h3>
					<ul>
						<?php foreach ( $changes as $row ) : ?>
							<li><span class="compare__dot"></span><?php echo esc_html( $row['before'] ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
				<div class="compare__side compare__side--after">
					<svg class="compare__mark" viewBox="0 0 201 178" aria-hidden="true" focusable="false"><path d="M14 0H141.500L201 93.500 134.500 178Z"/><path d="M67 80 134.500 178H0Z"/></svg>
					<h3 class="compare__title"><?php echo esc_html( devsign_option( 'svc_after' ) ); ?></h3>
					<ul>
						<?php foreach ( $changes as $row ) : ?>
							<li><span class="compare__dot"><?php echo devsign_icon( 'circle-check' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><?php echo esc_html( $row['after'] ); ?></li>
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
				<div data-reveal>
					<?php
					devsign_eyebrow( devsign_option( 'svc_receive_eyebrow' ), devsign_option( 'svc_receive_icon' ) );
					$heading( devsign_option( 'svc_receive_heading' ) );
					?>
				</div>
				<ol class="svc-list" data-reveal>
					<?php foreach ( $receive as $row ) : ?>
						<li><?php echo esc_html( $row['text'] ); ?></li>
					<?php endforeach; ?>
				</ol>
			</div>
			<?php if ( $tech ) : ?>
				<div class="svc-tech" data-reveal>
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
			<div class="faq__intro" data-reveal>
				<?php
				devsign_eyebrow( devsign_option( 'faq_eyebrow' ), devsign_option( 'faq_icon' ) );
				$heading( devsign_option( 'svc_faq_heading' ) );
				?>
				<div class="faq__text"><?php echo devsign_kses( devsign_option( 'svc_faq_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				<p class="faq__note"><?php echo esc_html( devsign_option( 'faq_note' ) ); ?></p>
				<?php devsign_button( devsign_option( 'faq_label' ), $email ? 'mailto:' . $email : devsign_meeting_url(), array( 'class' => 'btn--brand', 'icon' => 'mail-outline' ) ); ?>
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
