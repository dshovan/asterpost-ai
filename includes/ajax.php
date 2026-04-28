<?php
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// AJAX handler register.
add_action( 'wp_ajax_asterpost_ai_generate', 'asterpost_ai_ajax_generate' );

function asterpost_ai_ajax_generate() {

    // Nonce verify.
    if ( ! check_ajax_referer( 'asterpost_ai_nonce', 'nonce', false ) ) {
        wp_send_json_error( array( 'message' => 'Security check failed.' ), 403 );
    }

    // Permission check.
    if ( ! current_user_can( 'edit_posts' ) ) {
        wp_send_json_error( array( 'message' => 'Permission denied.' ), 403 );
    }

    // Sanitize input.
    $format  = sanitize_text_field( wp_unslash( $_POST['format'] ?? '' ) );
    $content = wp_kses_post( wp_unslash( $_POST['content'] ?? '' ) );

    // Validate.
    if ( empty( $format ) || empty( $content ) ) {
        wp_send_json_error( array( 'message' => 'Content or format missing.' ) );
    }

    // Format prompts.
    $prompts = array(
        'twitter'   => 'Convert this blog post into a Twitter thread of 5 tweets. Number each tweet (1/5, 2/5 etc). Max 280 chars each. Strong hook on tweet 1.',
        'tldr'      => 'Summarise this blog post into exactly 3 bullet points. Each under 20 words. Start each with a dash (-).',
        'linkedin'  => 'Convert this blog post into a LinkedIn post. Professional tone. Structure: opening insight (1-2 sentences) + example (3-4 sentences) + key takeaway + CTA question. Total: 150-200 words.',
        'email'     => 'Convert this blog post into an email newsletter. Return exactly in this format: SUBJECT: [subject line] PREVIEW: [50 char preview] --- [friendly opening] [3 short sections with bold headings] [CTA in square brackets]',
        'youtube'   => 'Convert this blog post into a YouTube script. Structure: HOOK (30 seconds) + INTRO + MAIN CONTENT (3-5 sections) + OUTRO with CTA. No filler words. Spoken English only.',
        'instagram' => 'Convert this blog post into 3 Instagram captions. Label each: VARIANT 1 - SHORT (under 100 chars): punchy one-liner. VARIANT 2 - MEDIUM (100-200 chars): insight + question. VARIANT 3 - LONG (200-400 chars): educational + CTA.',
        'facebook'  => 'Convert this blog post into a Facebook post. Conversational and friendly tone. 100-150 words. End with a question to encourage comments.',
    );

    if ( ! array_key_exists( $format, $prompts ) ) {
        wp_send_json_error( array( 'message' => 'Invalid format.' ) );
    }

    // API call.
    $result = asterpost_ai_call_api( $content, $prompts[ $format ] );

    // Error handling.
    if ( is_wp_error( $result ) ) {
        wp_send_json_error( array( 'message' => $result->get_error_message() ) );
    }

    // Success.
    wp_send_json_success( array( 'output' => $result ) );
}