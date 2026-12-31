<?php
/**
 * Quote request in two steps, opened by the "Discuss your project" buttons on every page.
 * Site Settings → Quote request.
 *
 * @package Devsign
 */

if ( ! devsign_option( 'request_show' ) ) {
	return;
}
$google  = Devsign_Google::client_id();
$privacy = get_privacy_policy_url();
$must    = '<span class="quote__must" aria-hidden="true">*</span>';
$maybe   = '<small>' . esc_html__( '(optional)', 'devsign' ) . '</small>';
$options = static function ( $field ) {
	foreach ( Devsign_Quotes::choices( $field ) as $choice ) {
		echo '<option value="' . esc_attr( $choice ) . '">' . esc_html( $choice ) . '</option>';
	}
};
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- $must and $maybe are escaped above.
?>
<dialog class="quote" data-quote aria-labelledby="quote-title">
	<button class="quote__close" type="button" data-quote-close aria-label="<?php esc_attr_e( 'Close', 'devsign' ); ?>"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
	<form class="quote__form" method="post" novalidate data-hint="<?php /* translators: %s: name of an industry. */ esc_attr_e( 'I would like to talk about a solution for %s.', 'devsign' ); ?>" data-endpoint="<?php echo esc_url( rest_url( 'devsign/v1/quote' ) ); ?>" data-error="<?php echo esc_attr( Devsign_Leads::message( 'failed' ) ); ?>">
		<div class="quote__scroll">
			<header class="quote__head" tabindex="-1" autofocus>
				<p class="quote__eyebrow"><?php echo esc_html( devsign_option( 'request_eyebrow' ) ); ?></p>
				<h2 class="headline" id="quote-title"><?php echo devsign_heading( devsign_option( 'request_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
				<div class="quote__text"><?php echo devsign_kses( devsign_option( 'request_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			</header>
			<div class="quote__steps">
				<button type="button" data-step="0" aria-current="step"><span class="quote__number"><span>1</span><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 13 4 4L19 7"/></svg></span><?php esc_html_e( 'Information', 'devsign' ); ?></button>
				<button type="button" data-step="1"><span class="quote__number"><span>2</span></span><?php esc_html_e( 'Budget', 'devsign' ); ?></button>
				<span class="quote__bar" aria-hidden="true"></span>
			</div>

			<div class="quote__step" role="group" aria-label="<?php esc_attr_e( 'Information', 'devsign' ); ?>" tabindex="-1">
				<?php if ( $google ) : ?>
					<div class="field google-check" data-client="<?php echo esc_attr( $google ); ?>" data-required="<?php echo esc_attr( Devsign_Leads::message( 'google' ) ); ?>" data-blocked="<?php esc_attr_e( 'The Google button could not load. Please turn off your ad blocker for this page, or email us instead.', 'devsign' ); ?>">
						<p class="google-check__label"><?php esc_html_e( 'Your Google account', 'devsign' ); ?> <?php echo $must; ?></p>
						<div class="google-check__button"></div>
						<p class="google-check__help"><?php esc_html_e( 'We use it only to confirm your name and email address.', 'devsign' ); ?></p>
						<p class="google-check__done" hidden><?php echo devsign_icon( 'circle-check' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="google-check__email"></span><button type="button"><?php esc_html_e( 'Change', 'devsign' ); ?></button></p>
						<input type="hidden" name="google_token" value="">
					</div>
				<?php endif; ?>
				<div class="field" data-error="<?php esc_attr_e( 'Please enter your full name.', 'devsign' ); ?>"><label for="qf-name"><?php esc_html_e( 'Full name', 'devsign' ); ?> <?php echo $must; ?></label><input id="qf-name" name="full_name" type="text" autocomplete="name" maxlength="150" placeholder="<?php esc_attr_e( 'Your full name', 'devsign' ); ?>" required></div>
				<?php if ( ! $google ) : ?>
					<div class="field field--half" data-error="<?php esc_attr_e( 'Please enter a valid email address.', 'devsign' ); ?>"><label for="qf-email"><?php esc_html_e( 'Email', 'devsign' ); ?> <?php echo $must; ?></label><input id="qf-email" name="email" type="email" autocomplete="email" maxlength="150" placeholder="<?php esc_attr_e( 'name@example.com', 'devsign' ); ?>" required></div>
				<?php endif; ?>
				<div class="field<?php echo $google ? '' : ' field--half'; ?>" data-error="<?php esc_attr_e( 'Please enter a valid phone number.', 'devsign' ); ?>"><label for="qf-phone"><?php esc_html_e( 'Phone number', 'devsign' ); ?> <?php echo $must; ?></label><div class="quote__phone"><span aria-hidden="true">+977</span><input id="qf-phone" name="phone" type="tel" autocomplete="tel" inputmode="tel" maxlength="25" placeholder="98XXXXXXXX" required></div></div>
				<div class="field"><label for="qf-company"><?php esc_html_e( 'Company name', 'devsign' ); ?> <?php echo $maybe; ?></label><input id="qf-company" name="company" type="text" autocomplete="organization" maxlength="150" placeholder="<?php esc_attr_e( 'Your company or organisation', 'devsign' ); ?>"></div>
				<div class="field" data-error="<?php esc_attr_e( 'Please choose a service.', 'devsign' ); ?>"><label for="qf-service"><?php esc_html_e( 'Which service is this about?', 'devsign' ); ?> <?php echo $must; ?></label><select id="qf-service" name="service" required><option value=""><?php esc_html_e( 'Select a service', 'devsign' ); ?></option><?php $options( 'services' ); ?></select></div>
				<div class="field" data-error="<?php esc_attr_e( 'Please describe your project in a sentence or two.', 'devsign' ); ?>"><label for="qf-about"><?php esc_html_e( 'In short, what is this project about?', 'devsign' ); ?> <?php echo $must; ?></label><textarea id="qf-about" name="about" rows="3" minlength="10" maxlength="3000" placeholder="<?php esc_attr_e( 'We need a website where customers can …', 'devsign' ); ?>" required></textarea></div>
				<div class="field"><label for="qf-site"><?php esc_html_e( 'Your current or planned website address', 'devsign' ); ?> <?php echo $maybe; ?></label><input id="qf-site" name="site_address" type="text" inputmode="url" autocomplete="off" maxlength="150" placeholder="www.example.com"></div>
				<p class="field-trap" aria-hidden="true"><label for="qf-website">Website</label><input id="qf-website" name="website" type="text" tabindex="-1" autocomplete="off"></p>
			</div>

			<div class="quote__step" role="group" aria-label="<?php esc_attr_e( 'Budget', 'devsign' ); ?>" tabindex="-1" hidden>
				<div class="field" data-error="<?php esc_attr_e( 'Please choose a budget.', 'devsign' ); ?>"><label for="qf-budget"><?php esc_html_e( 'What is your estimated budget?', 'devsign' ); ?> <?php echo $must; ?> <small><?php esc_html_e( '(only an estimate, we can talk about it)', 'devsign' ); ?></small></label><select id="qf-budget" name="budget" required><option value=""><?php esc_html_e( 'Select', 'devsign' ); ?></option><?php $options( 'budgets' ); ?></select></div>
				<fieldset class="field quote__times" data-error="<?php esc_attr_e( 'Please choose a time.', 'devsign' ); ?>"><legend><?php esc_html_e( 'How soon do you need it?', 'devsign' ); ?> <?php echo $must; ?></legend>
					<div>
						<?php foreach ( Devsign_Quotes::choices( 'times' ) as $choice ) : ?>
							<label><input name="time" type="radio" value="<?php echo esc_attr( $choice ); ?>" required><span><?php echo esc_html( $choice ); ?></span></label>
						<?php endforeach; ?>
					</div>
				</fieldset>
				<div class="field" data-error="<?php esc_attr_e( 'Please choose an answer.', 'devsign' ); ?>"><label for="qf-search"><?php esc_html_e( 'How important is it to be found on Google (SEO)?', 'devsign' ); ?> <?php echo $must; ?></label><select id="qf-search" name="search" required><option value=""><?php esc_html_e( 'Select', 'devsign' ); ?></option><?php $options( 'search' ); ?></select></div>
				<div class="field quote__checks">
					<label><input name="logo" type="checkbox" value="1"><span><?php esc_html_e( 'I already have a logo or brand material', 'devsign' ); ?></span></label>
					<label><input name="hosting" type="checkbox" value="1"><span><?php esc_html_e( 'I need hosting and business email', 'devsign' ); ?></span></label>
				</div>
				<div class="field quote__checks quote__consent" data-error="<?php esc_attr_e( 'Please agree, so that we may answer you.', 'devsign' ); ?>">
					<label><input name="consent" type="checkbox" value="1" required><span><?php
					/* translators: %s: name of the website. */
					echo esc_html( sprintf( __( 'I agree that %s may contact me about this request', 'devsign' ), get_bloginfo( 'name' ) ) );
					echo $privacy ? esc_html__( ', as described in the', 'devsign' ) . ' <a href="' . esc_url( $privacy ) . '" target="_blank">' . esc_html__( 'Privacy Policy', 'devsign' ) . '</a>.' : '.';
					?> <?php echo $must; ?></span></label>
				</div>
			</div>

			<div class="quote__done" tabindex="-1" hidden>
				<span class="quote__tick" aria-hidden="true"><svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4L19 7"/></svg></span>
				<p></p>
				<button class="btn btn--brand btn--large" type="button" data-quote-close><?php esc_html_e( 'Close', 'devsign' ); ?></button>
			</div>
		</div>
		<div class="quote__foot">
			<p class="quote__status" role="alert"></p>
			<button class="btn btn--line btn--large" type="button" data-quote-back hidden><?php echo devsign_icon( 'arrow-left' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'Back', 'devsign' ); ?></span></button>
			<button class="btn btn--brand btn--large" type="submit"><span data-next="<?php esc_attr_e( 'Next: Budget Details', 'devsign' ); ?>" data-send="<?php echo esc_attr( devsign_option( 'request_button' ) ); ?>" data-wait="<?php esc_attr_e( 'Sending …', 'devsign' ); ?>"><?php esc_html_e( 'Next: Budget Details', 'devsign' ); ?></span><?php echo devsign_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
		</div>
	</form>
</dialog>
