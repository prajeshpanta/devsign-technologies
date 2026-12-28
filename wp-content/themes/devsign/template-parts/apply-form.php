<?php
/**
 * Application form of a job. Shares its look and script with the contact form.
 *
 * @package Devsign
 */

$state  = isset( $_GET['apply'] ) ? sanitize_key( $_GET['apply'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- display only.
$notice = $state ? Devsign_Applications::message( $state ) : '';
$types  = '.' . implode( ',.', Devsign_Applications::EXTENSIONS );
?>
<section class="section apply" id="apply" aria-labelledby="apply-title">
	<div class="container apply__inner">
		<div class="section-head section-head--center">
			<h2 class="headline" id="apply-title"><?php echo devsign_heading( devsign_option( 'apply_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<div class="section-head__text"><?php echo devsign_kses( devsign_option( 'apply_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		</div>
		<form class="contact-form" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-endpoint="<?php echo esc_url( rest_url( 'devsign/v1/apply' ) ); ?>" data-error="<?php echo esc_attr( Devsign_Applications::message( 'failed' ) ); ?>">
			<input type="hidden" name="action" value="devsign_apply">
			<input type="hidden" name="job" value="<?php the_ID(); ?>">
			<p class="field field--half"><label for="af-name"><?php esc_html_e( 'Full name', 'devsign' ); ?></label><input id="af-name" name="name" type="text" autocomplete="name" maxlength="120" required></p>
			<p class="field field--half"><label for="af-email"><?php esc_html_e( 'Email', 'devsign' ); ?></label><input id="af-email" name="email" type="email" autocomplete="email" maxlength="150" required></p>
			<p class="field field--half"><label for="af-phone"><?php esc_html_e( 'Phone', 'devsign' ); ?></label><input id="af-phone" name="phone" type="tel" autocomplete="tel" maxlength="30" required></p>
			<p class="field field--half"><label for="af-portfolio"><?php esc_html_e( 'Portfolio or LinkedIn link (optional)', 'devsign' ); ?></label><input id="af-portfolio" name="portfolio" type="url" maxlength="300" placeholder="https://"></p>
			<p class="field"><label for="af-cv"><?php esc_html_e( 'Your CV (PDF or Word, 5 MB at most)', 'devsign' ); ?></label><input id="af-cv" name="cv" type="file" accept="<?php echo esc_attr( $types ); ?>" data-max="<?php echo (int) Devsign_Applications::MAX_SIZE; ?>" data-error="<?php echo esc_attr( Devsign_Applications::message( 'file' ) ); ?>" required></p>
			<p class="field"><label for="af-message"><?php esc_html_e( 'Why do you want this job? (optional)', 'devsign' ); ?></label><textarea id="af-message" name="message" rows="5" maxlength="5000"></textarea></p>
			<p class="field-trap" aria-hidden="true"><label for="af-website">Website</label><input id="af-website" name="website" type="text" tabindex="-1" autocomplete="off"></p>
			<div class="contact-form__status<?php echo $notice ? ( 'sent' === $state ? ' is-success' : ' is-error' ) : ''; ?>" role="status" tabindex="-1"><?php echo esc_html( $notice ); ?></div>
			<button class="btn btn--brand contact-form__submit" type="submit"><span><?php echo esc_html( devsign_option( 'apply_button' ) ); ?></span><span class="btn__icon"><?php echo devsign_icon( 'arrow-up-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></button>
			<?php if ( devsign_option( 'apply_privacy' ) ) : ?>
				<p class="apply__privacy"><?php echo devsign_kses( devsign_option( 'apply_privacy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<?php endif; ?>
		</form>
	</div>
</section>
