<?php
/**
 * Project page: cover, overview with facts, screens, what was built and the technology.
 *
 * @package Devsign
 */

get_header();
while ( have_posts() ) :
	the_post();
	$list     = static fn( $key ) => array_filter( array_map( 'trim', explode( ',', (string) devsign_meta( $key ) ) ) );
	$rows     = static fn( $key, $need ) => array_values( array_filter( (array) devsign_meta( $key ), static fn( $row ) => is_array( $row ) && ! empty( $row[ $need ] ) ) );
	$website  = devsign_url( devsign_meta( 'url' ) );
	$content  = trim( apply_filters( 'the_content', get_the_content() ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- core filter.
	$services = $list( 'services' );
	$built    = $rows( 'built', 'title' );
	$tech     = $rows( 'tech', 'name' );
	$screens  = array_filter( wp_parse_id_list( devsign_meta( 'screens' ) ), 'wp_attachment_is_image' );
	$phone    = devsign_image( devsign_meta( 'phone' ), 'medium_large', array( 'sizes' => '220px' ) );
	$logo     = devsign_image( devsign_meta( 'logo' ), 'medium', array( 'class' => 'work-logo', 'sizes' => '170px' ) );
	$cover    = devsign_browser( get_post_thumbnail_id(), $website, '(max-width:1240px) 92vw, 1100px', true );
	$facts    = array_filter(
		array(
			__( 'Industry', 'devsign' ) => devsign_meta( 'industry' ),
			__( 'Location', 'devsign' ) => devsign_meta( 'location' ),
			__( 'Project type', 'devsign' ) => devsign_meta( 'kind' ),
		)
	);
	$logos    = array();
	foreach ( devsign_items( 'ds_tech' ) as $item ) {
		$logos[ strtolower( $item->post_title ) ] = $item;
	}
	$id     = get_the_ID();
	$others = array_values( array_filter( devsign_items( 'ds_project' ), static fn( $item ) => $item->ID !== $id ) );
	// Continue with the projects that follow this one in the list.
	$after  = array_values( array_filter( $others, static fn( $item ) => $item->menu_order > get_post( $id )->menu_order ) );
	$others = array_slice( array_unique( array_merge( $after, $others ), SORT_REGULAR ), 0, 2 );

	devsign_page_hero( array( 'badge' => devsign_option( 'work_eyebrow' ), 'icon' => devsign_option( 'work_icon' ), 'badge_url' => get_post_type_archive_link( 'ds_project' ), 'title' => get_the_title(), 'text' => has_excerpt() ? get_the_excerpt() : '' ) );
	?>
	<?php if ( $cover ) : ?>
		<div class="work-cover<?php echo $phone ? ' work-cover--phone' : ''; ?>">
			<div class="container">
				<?php echo $cover; // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php echo $phone ? '<div class="work-phone">' . $phone . '</div>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		</div>
	<?php endif; ?>

	<section class="section work-intro">
		<div class="container work-intro__grid">
			<div>
				<h2 class="headline"><?php echo devsign_heading( devsign_option( 'work_about' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
				<div class="entry-content"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- filtered post content. ?></div>
				<?php devsign_button( devsign_option( 'work_visit' ), $website, array( 'class' => 'btn--brand btn--large', 'icon' => 'arrow-up-right' ) ); ?>
			</div>
			<div>
			<?php echo $logo; // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<dl class="work-facts">
				<?php foreach ( $facts as $label => $value ) : ?>
					<div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div>
				<?php endforeach; ?>
				<?php if ( $services ) : ?>
					<div><dt><?php esc_html_e( 'Services', 'devsign' ); ?></dt><dd class="work-facts__tags"><?php foreach ( $services as $service ) : ?><span><?php echo esc_html( $service ); ?></span><?php endforeach; ?></dd></div>
				<?php endif; ?>
			</dl>
			</div>
		</div>
	</section>

	<?php if ( $screens ) : ?>
		<section class="section section--tint work-screens" aria-label="<?php esc_attr_e( 'Screens of the website', 'devsign' ); ?>">
			<?php
			devsign_marquee(
				$screens,
				static fn( $screen, $first ) => devsign_image( $screen, 'large', array( 'class' => 'work-screens__img', 'sizes' => '(max-width:767px) 78vw, 640px' ) + ( $first ? array() : array( 'alt' => '' ) ) ),
				'marquee--screens',
				6
			);
			?>
		</section>
	<?php endif; ?>

	<?php if ( $built ) : ?>
		<section class="section work-built">
			<div class="container">
				<div class="work-built__head">
					<h2 class="headline"><?php echo devsign_heading( devsign_option( 'work_built' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
					<?php if ( devsign_meta( 'built_text' ) ) : ?>
						<p><?php echo esc_html( devsign_meta( 'built_text' ) ); ?></p>
					<?php endif; ?>
				</div>
				<ul class="work-built__list<?php echo in_array( count( $built ), array( 2, 4 ), true ) ? ' work-built__list--two' : ''; ?>">
					<?php foreach ( $built as $row ) : ?>
						<li data-reveal>
							<span class="work-built__icon"><?php echo devsign_icon( empty( $row['icon'] ) ? 'duo-star' : $row['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<h3><?php echo esc_html( $row['title'] ); ?></h3>
							<p><?php echo esc_html( $row['text'] ?? '' ); ?></p>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $tech ) : ?>
		<section class="section section--tint work-tech">
			<div class="container">
				<h2 class="headline"><?php echo devsign_heading( devsign_option( 'work_tech' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
				<ul class="work-tech__list">
					<?php
					foreach ( $tech as $row ) :
						$logo = devsign_image( $row['logo'] ?? 0, 'thumbnail', array( 'alt' => '' ) );
						$item = $logos[ strtolower( $row['name'] ) ] ?? null;
						$logo = $logo ? $logo : ( $item ? devsign_logo_image( $item ) : devsign_icon( 'code' ) );
						?>
						<li data-reveal>
							<span class="work-tech__logo" aria-hidden="true"><?php echo $logo; // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<h3><?php echo esc_html( $row['name'] ); ?></h3>
							<p><?php echo esc_html( $row['text'] ?? '' ); ?></p>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( devsign_meta( 'quote' ) ) : ?>
		<section class="section work-quote">
			<figure class="container">
				<blockquote><?php echo esc_html( devsign_meta( 'quote' ) ); ?></blockquote>
				<?php if ( devsign_meta( 'quote_name' ) ) : ?>
					<figcaption><?php echo esc_html( devsign_meta( 'quote_name' ) ); ?></figcaption>
				<?php endif; ?>
			</figure>
		</section>
	<?php endif; ?>

	<?php if ( $others ) : ?>
		<section class="section work-more">
			<div class="container">
				<div class="work-more__head">
					<h2 class="headline"><?php echo devsign_heading( devsign_option( 'work_more' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
					<?php devsign_button( devsign_option( 'work_all_link' ), get_post_type_archive_link( 'ds_project' ), array( 'class' => 'btn--line', 'icon' => 'arrow-right' ) ); ?>
				</div>
				<div class="work__grid">
					<?php
					foreach ( $others as $project ) {
						get_template_part( 'template-parts/project-card', null, array( 'project' => $project ) );
					}
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
endwhile;
get_footer();
