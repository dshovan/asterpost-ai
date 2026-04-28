<?php
// Exit if accessed directly.
if (! defined('ABSPATH')) {
    exit;
}

/**
 * Main function — sends API request to the relevant provider based on settings.
 */
function asterpost_ai_call_api($post_content, $system_prompt)
{
    $provider = get_option('asterpost_ai_provider', 'openai');

    if ('gemini' === $provider) {
        return asterpost_ai_call_gemini($post_content, $system_prompt);
    }

    return asterpost_ai_call_openai($post_content, $system_prompt);
}

/**
 * OpenAI API call.
 */
function asterpost_ai_call_openai($post_content, $system_prompt)
{
    $api_key = get_option('asterpost_ai_openai_key', '');
    $model   = get_option('asterpost_ai_model', 'gpt-3.5-turbo');

    if (empty($api_key)) {
        return new WP_Error(
            'no_api_key',
            'OpenAI API key not found. Please add your API key in Settings → PostCastAI.'
        );
    }

    $body = wp_json_encode(array(
        'model'      => $model,
        'max_tokens' => 1000,
        'messages'   => array(
            array('role' => 'system', 'content' => $system_prompt),
            array('role' => 'user',   'content' => wp_strip_all_tags($post_content)),
        ),
    ));

    $response = wp_remote_post(
        'https://api.openai.com/v1/chat/completions',
        array(
            'timeout' => 60,
            'headers' => array(
                'Authorization' => 'Bearer ' . $api_key,
                'Content-Type'  => 'application/json',
            ),
            'body' => $body,
        )
    );

    if (is_wp_error($response)) {
        return new WP_Error('request_failed', 'Request failed: ' . $response->get_error_message());
    }

    $http_code = wp_remote_retrieve_response_code($response);
    $data      = json_decode(wp_remote_retrieve_body($response), true);

    if (200 !== $http_code) {
        $error_msg = $data['error']['message'] ?? 'Unknown OpenAI error.';
        return new WP_Error('api_error', $error_msg);
    }

    return $data['choices'][0]['message']['content'] ?? '';
}

/**
 * Google Gemini API call.
 */
function asterpost_ai_call_gemini($post_content, $system_prompt)
{
    $api_key      = get_option('asterpost_ai_gemini_key', '');
    $gemini_model = get_option('asterpost_ai_gemini_model', 'gemini-2.5-flash');

    if (empty($api_key)) {
        return new WP_Error(
            'no_gemini_key',
            'Gemini API key not found. Please add your API key in Settings → AsterPostAI.'
        );
    }

    $body = wp_json_encode(array(
        'contents' => array(
            array(
                'parts' => array(
                    array('text' => $system_prompt . "\n\n" . wp_strip_all_tags($post_content)),
                ),
            ),
        ),
    ));

    $response = wp_remote_post(
        'https://generativelanguage.googleapis.com/v1beta/models/' . $gemini_model . ':generateContent?key=' . $api_key,
        array(
            'timeout' => 60,
            'headers' => array('Content-Type' => 'application/json'),
            'body'    => $body,
        )
    );

    if (is_wp_error($response)) {
        return new WP_Error('request_failed', 'Request failed: ' . $response->get_error_message());
    }

    $http_code = wp_remote_retrieve_response_code($response);
    $data      = json_decode(wp_remote_retrieve_body($response), true);

    if (200 !== $http_code) {
        $error_msg = $data['error']['message'] ?? 'Unknown Gemini error.';
        return new WP_Error('api_error', $error_msg);
    }

    return $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
}
