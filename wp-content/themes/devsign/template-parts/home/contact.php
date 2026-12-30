<?php
/**
 * Contact form. Used on the home, contact and service pages.
 *
 * @package Devsign
 */

$subjects = array_filter( wp_list_pluck( (array) devsign_option( 'form_subjects' ), 'text' ) );
$state    = isset( $_GET['form'] ) ? sanitize_key( $_GET['form'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- display only.
$google   = Devsign_Google::client_id();
$industry = isset( $_GET['industry'] ) && is_string( $_GET['industry'] ) ? get_page_by_path( sanitize_title( wp_unslash( $_GET['industry'] ) ), OBJECT, 'ds_industry' ) : null; // phpcs:ignore WordPress.Security.NonceVerification -- display only.
$industry = $industry && 'publish' === $industry->post_status ? $industry : null;
$notice   = $state ? Devsign_Leads::message( $state ) : '';
?>
<section class="section contact-panel" id="contact-form" aria-labelledby="contact-form-title">
	<div class="container contact-panel__inner">
		<div class="contact-panel__intro" data-reveal>
			<h2 class="headline" id="contact-form-title"><?php echo devsign_heading( devsign_option( 'form_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<div class="contact-panel__text"><?php echo devsign_kses( devsign_option( 'form_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		</div>
		<ul class="contact-points">
			<?php foreach ( (array) devsign_option( 'form_points' ) as $point ) : ?>
				<li><span class="contact-points__icon"><?php echo devsign_icon( empty( $point['icon'] ) ? 'circle-check' : $point['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><span><strong><?php echo esc_html( $point['title'] ); ?></strong><?php echo esc_html( $point['text'] ); ?></span></li>
			<?php endforeach; ?>
		</ul>
		<form class="contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-endpoint="<?php echo esc_url( rest_url( 'devsign/v1/contact' ) ); ?>" data-error="<?php echo esc_attr( Devsign_Leads::message( 'failed' ) ); ?>">
			<input type="hidden" name="action" value="devsign_contact">
			<?php if ( $google ) : ?>
				<div class="field google-check" data-client="<?php echo esc_attr( $google ); ?>" data-required="<?php echo esc_attr( Devsign_Leads::message( 'google' ) ); ?>" data-blocked="<?php esc_attr_e( 'The Google button could not load. Please turn off your ad blocker for this page, or email us instead.', 'devsign' ); ?>">
					<p class="google-check__label"><?php esc_html_e( 'Your Google account', 'devsign' ); ?></p>
					<div class="google-check__button"></div>
					<p class="google-check__help"><?php esc_html_e( 'We use it only to confirm your name and email address.', 'devsign' ); ?></p>
					<p class="google-check__done" hidden><?php echo devsign_icon( 'circle-check' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="google-check__email"></span><button type="button"><?php esc_html_e( 'Change', 'devsign' ); ?></button></p>
					<noscript><p><?php esc_html_e( 'Please turn on JavaScript to send a message, or email us instead.', 'devsign' ); ?></p></noscript>
					<input type="hidden" name="google_token" value="">
				</div>
			<?php endif; ?>
			<p class="field field--half"><label for="cf-first"><?php esc_html_e( 'First Name', 'devsign' ); ?></label><input id="cf-first" name="first_name" type="text" autocomplete="given-name" maxlength="70" placeholder="<?php esc_attr_e( 'Your first name', 'devsign' ); ?>" required></p>
			<p class="field field--half"><label for="cf-last"><?php esc_html_e( 'Last Name', 'devsign' ); ?></label><input id="cf-last" name="last_name" type="text" autocomplete="family-name" maxlength="70" placeholder="<?php esc_attr_e( 'Your last name', 'devsign' ); ?>"></p>
			<?php if ( ! $google ) : ?>
			<p class="field"><label for="cf-email"><?php esc_html_e( 'Email', 'devsign' ); ?></label><input id="cf-email" name="email" type="email" autocomplete="email" maxlength="150" placeholder="<?php esc_attr_e( 'Your email', 'devsign' ); ?>" required></p>
			<?php endif; ?>
			<?php if ( $subjects ) : ?>
				<p class="field"><label for="cf-subject"><?php esc_html_e( 'Subject', 'devsign' ); ?></label><select id="cf-subject" name="subject">
					<?php foreach ( $subjects as $subject ) : ?>
						<option><?php echo esc_html( $subject ); ?></option>
					<?php endforeach; ?>
				</select></p>
			<?php endif; ?>
			<p class="field"><label for="cf-message"><?php esc_html_e( 'Message', 'devsign' ); ?></label><textarea id="cf-message" name="message" rows="5" maxlength="5000" placeholder="<?php esc_attr_e( 'How can we help you?', 'devsign' ); ?>" required><?php
			if ( $industry ) {
				/* translators: %s: name of an industry. */
				echo esc_textarea( sprintf( __( 'I would like to talk about a solution for %s.', 'devsign' ), html_entity_decode( get_the_title( $industry ), ENT_QUOTES, 'UTF-8' ) ) . "\n\n" );
			}
			?></textarea></p>
			<p class="field-trap" aria-hidden="true"><label for="cf-website">Website</label><input id="cf-website" name="website" type="text" tabindex="-1" autocomplete="off"></p>
			<div class="contact-form__status<?php echo $notice ? ( 'sent' === $state ? ' is-success' : ' is-error' ) : ''; ?>" role="status" tabindex="-1"><?php echo esc_html( $notice ); ?></div>
			<button class="btn btn--brand contact-form__submit" type="submit"><span><?php echo esc_html( devsign_option( 'form_button' ) ); ?></span><span class="btn__icon"><?php echo devsign_icon( 'arrow-up-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></button>
		</form>
	</div>
</section>
