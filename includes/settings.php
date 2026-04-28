<?php
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function asterpost_ai_add_settings_page() {
    add_options_page(
        'AsterPostAI Settings',
        'AsterPostAI',
        'manage_options',
        'asterpost-ai',
        'asterpost_ai_render_settings'
    );
}
add_action( 'admin_menu', 'asterpost_ai_add_settings_page' );

function asterpost_ai_render_settings() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    if ( isset( $_POST['asterpost_ai_save'] ) ) {
        check_admin_referer( 'asterpost_ai_settings_save' );

        $provider = sanitize_text_field( wp_unslash( $_POST['asterpost_ai_provider'] ?? 'openai' ) );
        update_option( 'asterpost_ai_provider', $provider );

        $openai_key = sanitize_text_field( wp_unslash( $_POST['asterpost_ai_openai_key'] ?? '' ) );
        update_option( 'asterpost_ai_openai_key', $openai_key );

        $gemini_key = sanitize_text_field( wp_unslash( $_POST['asterpost_ai_gemini_key'] ?? '' ) );
        update_option( 'asterpost_ai_gemini_key', $gemini_key );

        $model = sanitize_text_field( wp_unslash( $_POST['asterpost_ai_model'] ?? 'gpt-3.5-turbo' ) );
        update_option( 'asterpost_ai_model', $model );

        $gemini_model = sanitize_text_field( wp_unslash( $_POST['asterpost_ai_gemini_model'] ?? 'gemini-2.5-flash' ) );
        update_option( 'asterpost_ai_gemini_model', $gemini_model );

        echo '<div class="notice notice-success"><p>Settings saved!</p></div>';
    }

    $provider   = get_option( 'asterpost_ai_provider', 'openai' );
    $openai_key = get_option( 'asterpost_ai_openai_key', '' );
    $gemini_key = get_option( 'asterpost_ai_gemini_key', '' );
    $model      = get_option( 'asterpost_ai_model', 'gpt-3.5-turbo' );
    ?>
    <div class="wrap">
        <h1>AsterPostAI Settings</h1>
        <form method="post">
            <?php wp_nonce_field( 'asterpost_ai_settings_save' ); ?>

            <table class="form-table">
                <tr>
                    <th>API Provider</th>
                    <td>
                        <select name="asterpost_ai_provider">
                            <option value="openai" <?php selected( $provider, 'openai' ); ?>>
                                OpenAI (GPT)
                            </option>
                            <option value="gemini" <?php selected( $provider, 'gemini' ); ?>>
                                Google Gemini — Free tier available
                            </option>
                        </select>
                        <p class="description">
                            Gemini free tier does not require any billing information.
                        </p>
                    </td>
                </tr>
                <tr>
                    <th>OpenAI API Key</th>
                    <td>
                        <input
                            type="password"
                            name="asterpost_ai_openai_key"
                            value="<?php echo esc_attr( $openai_key ); ?>"
                            class="regular-text"
                            placeholder="sk-..."
                        />
                        <p class="description">
                            Get your API key from <a href="https://platform.openai.com/account/api-keys" target="_blank">OpenAI dashboard</a>. Billing required.
                        </p>
                    </td>
                </tr>
                <tr>
                    <th>GPT Model</th>
                    <td>
                        <select name="asterpost_ai_model">
                            <option value="gpt-3.5-turbo" <?php selected( $model, 'gpt-3.5-turbo' ); ?>>
                                GPT-3.5 Turbo — Budget-friendly
                            </option>
                            <option value="gpt-4o" <?php selected( $model, 'gpt-4o' ); ?>>
                                GPT-4o — Smart &amp; fast
                            </option>
                        </select>
                        <p class="description">
                            If Gemini is selected as provider, this setting will be ignored.
                        </p>
                    </td>
                </tr>
                <tr>
                    <th>Gemini API Key</th>
                    <td>
                        <input
                            type="password"
                            name="asterpost_ai_gemini_key"
                            value="<?php echo esc_attr( $gemini_key ); ?>"
                            class="regular-text"
                            placeholder="AIza..."
                        />
                        <p class="description">
                            Get your free API key from <a href="https://aistudio.google.com" target="_blank">Google AI Studio</a>. No billing required for free tier.
                        </p>
                    </td>
                </tr>
                <tr>
                    <th>Gemini Model</th>
                    <td>
                        <select name="asterpost_ai_gemini_model">
                            <option value="gemini-2.5-flash" <?php selected( get_option( 'asterpost_ai_gemini_model', 'gemini-2.5-flash' ), 'gemini-2.5-flash' ); ?>>
                                Gemini 2.5 Flash — Fast, free tier
                            </option>
                            <option value="gemini-2.5-pro" <?php selected( get_option( 'asterpost_ai_gemini_model', 'gemini-2.5-flash' ), 'gemini-2.5-pro' ); ?>>
                                Gemini 2.5 Pro — Smarter, paid only
                            </option>
                        </select>
                        <p class="description">
                            Gemini 2.5 Flash is free with some limitations. Gemini 2.5 Pro requires payment but offers better performance.
                        </p>
                    </td>
                </tr>
            </table>

            <input type="hidden" name="asterpost_ai_save" value="1" />
            <?php submit_button( 'Save Settings' ); ?>
        </form>
    </div>
    <?php
}