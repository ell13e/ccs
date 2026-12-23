<?php
/**
 * Finding what fits as a chat: the button and the panel (inc/care-chat.php).
 *
 * Every line the chat says that is not already on the finder page is here,
 * so none of it is written into the script.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$contact = ccs_get_contact_info();
$phone   = trim( (string) $contact['phone'] );
$words   = array(
	'open'      => ccs_copy( 'chat_button' ),
	'resume'    => __( 'Back to your answers', 'ccs-wp-theme' ),
	'wait'      => __( 'One moment…', 'ccs-wp-theme' ),
	'change'    => __( 'Change', 'ccs-wp-theme' ),
	/* translators: %s: the answer given. */
	'changeOne' => __( 'Change your answer: %s', 'ccs-wp-theme' ),
	'any'       => __( 'Choose any that apply', 'ccs-wp-theme' ),
	'done'      => __( 'That’s everything', 'ccs-wp-theme' ),
	'condHint'  => __( 'Type a condition, or describe it in your own words.', 'ccs-wp-theme' ),
	'skip'      => __( 'No, or I’d rather not say', 'ccs-wp-theme' ),
	'check'     => __( 'Check', 'ccs-wp-theme' ),
	/* translators: %s: one or two kinds of care. */
	'sofar'     => __( 'It sounds like %s may fit.', 'ccs-wp-theme' ),
	'and'       => __( 'and', 'ccs-wp-theme' ),
	'cost'      => __( 'Next, a few quick questions so we can work out a rough weekly cost.', 'ccs-wp-theme' ),
	'notUrgent' => __( 'We are not an emergency service.', 'ccs-wp-theme' ),
	'back'      => __( 'Back to your results', 'ccs-wp-theme' ),
	'failed'    => '' !== $phone
		/* translators: %s: phone number. */
		? sprintf( __( 'Sorry, that didn’t work. Please try again, or call us on %s.', 'ccs-wp-theme' ), $phone )
		: __( 'Sorry, that didn’t work. Please try again.', 'ccs-wp-theme' ),
	'retry'     => __( 'Try again', 'ccs-wp-theme' ),
);
?>
<a class="care-chat-open" href="<?php echo esc_url( ccs_care_finder_url() ); ?>" data-ccs-track>
	<?php echo ccs_icon( 'question' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG from ccs_icon(). ?>
	<span><?php echo esc_html( $words['open'] ); ?></span>
</a>
<section class="care-chat" id="care-chat" role="dialog" aria-labelledby="care-chat-title" data-url="<?php echo esc_url( ccs_care_finder_url() ); ?>" data-words="<?php echo esc_attr( wp_json_encode( $words ) ); ?>" hidden>
	<div class="care-chat__top">
		<h2 class="care-chat__title" id="care-chat-title"><?php esc_html_e( 'Finding what fits', 'ccs-wp-theme' ); ?></h2>
		<?php get_template_part( 'template-parts/a11y-menu', null, array( 'class' => 'a11y-menu--chat', 'id' => 'chat' ) ); ?>
		<button type="button" class="care-chat__tool" data-restart><?php esc_html_e( 'Start again', 'ccs-wp-theme' ); ?></button>
		<button type="button" class="care-chat__tool" data-close aria-label="<?php esc_attr_e( 'Close the chat', 'ccs-wp-theme' ); ?>"><?php echo ccs_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG from ccs_icon(). ?></button>
	</div>
	<template class="care-chat__intro-source">
		<div class="care-chat__intro">
			<?php echo ccs_care_chat_loop(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- numbers only, built in inc/care-chat.php. ?>
			<p class="care-chat__hello"><?php echo esc_html( ccs_copy( 'chat_hello' ) ); ?></p>
		</div>
	</template>
	<div class="care-chat__log" role="log" aria-live="polite" aria-label="<?php esc_attr_e( 'Conversation', 'ccs-wp-theme' ); ?>" tabindex="0"></div>
	<div class="care-chat__reply" tabindex="-1"></div>
</section>
