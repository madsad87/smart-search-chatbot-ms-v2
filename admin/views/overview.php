<?php
/**
 * Overview page template for Smart Search Chatbot admin
 */

defined('ABSPATH') || exit;

// Get some basic status information
$persona_settings = get_option('ssgc_persona_settings', []);
$openai_key = get_option('ssgc_openai_api_key');
$smart_search_url = get_option('ssgc_smart_search_url');
$logs_enabled = true; // Chat logs are always enabled in this plugin

?>
<div class="wrap">
    <h1><?php esc_html_e('Smart Search Chatbot', 'ssgc'); ?></h1>
    
    <p><?php esc_html_e('Welcome to Smart Search Chatbot! This plugin provides an intelligent chatbot interface using WP Engine\'s Smart Search AI Vector Database and OpenAI\'s API for generating responses.', 'ssgc'); ?></p>
    
    <!-- Status Overview -->
    <div class="card" style="max-width: 600px; margin: 20px 0;">
        <h2 class="title"><?php esc_html_e('Status Overview', 'ssgc'); ?></h2>
        <table class="form-table" style="margin: 0;">
            <tbody>
                <tr>
                    <th scope="row"><?php esc_html_e('Configuration', 'ssgc'); ?></th>
                    <td>
                        <?php if (!empty($openai_key) && !empty($smart_search_url)): ?>
                            <span style="color: #46b450;">✓ <?php esc_html_e('Configured', 'ssgc'); ?></span>
                        <?php else: ?>
                            <span style="color: #dc3232;">⚠ <?php esc_html_e('Needs Setup', 'ssgc'); ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Persona', 'ssgc'); ?></th>
                    <td>
                        <?php if (!empty($persona_settings['last_saved'])): ?>
                            <span style="color: #46b450;">✓ <?php esc_html_e('Customized', 'ssgc'); ?></span>
                            <small style="color: #666; display: block;">
                                <?php echo esc_html(sprintf(__('Last updated: %s', 'ssgc'), $persona_settings['last_saved'])); ?>
                            </small>
                        <?php else: ?>
                            <span style="color: #ffb900;">⚡ <?php esc_html_e('Using Defaults', 'ssgc'); ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Chat Logs', 'ssgc'); ?></th>
                    <td>
                        <?php if ($logs_enabled): ?>
                            <span style="color: #46b450;">✓ <?php esc_html_e('Active', 'ssgc'); ?></span>
                        <?php else: ?>
                            <span style="color: #666;">○ <?php esc_html_e('Disabled', 'ssgc'); ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    
    <!-- Quick Links -->
    <h2><?php esc_html_e('Quick Links', 'ssgc'); ?></h2>
    <div class="card" style="max-width: 600px;">
        <ul style="margin: 15px 0; padding-left: 20px;">
            <li style="margin-bottom: 8px;">
                <a href="<?php echo esc_url(admin_url('admin.php?page=ssc-chatbot-logs')); ?>" class="button-link">
                    <strong><?php esc_html_e('Chat Logs', 'ssgc'); ?></strong>
                </a>
                <span style="color: #666; margin-left: 10px;"><?php esc_html_e('View conversation history and manage chat data', 'ssgc'); ?></span>
            </li>
            <li style="margin-bottom: 8px;">
                <a href="<?php echo esc_url(admin_url('admin.php?page=ssc-chat-logs-settings')); ?>" class="button-link">
                    <strong><?php esc_html_e('Log Settings', 'ssgc'); ?></strong>
                </a>
                <span style="color: #666; margin-left: 10px;"><?php esc_html_e('Configure automatic log pruning and retention', 'ssgc'); ?></span>
            </li>
            <li style="margin-bottom: 8px;">
                <a href="<?php echo esc_url(admin_url('admin.php?page=ssgc-persona')); ?>" class="button-link">
                    <strong><?php esc_html_e('Persona', 'ssgc'); ?></strong>
                </a>
                <span style="color: #666; margin-left: 10px;"><?php esc_html_e('Customize chatbot personality and response style', 'ssgc'); ?></span>
            </li>
            <li style="margin-bottom: 8px;">
                <a href="<?php echo esc_url(admin_url('admin.php?page=ssgc-settings')); ?>" class="button-link">
                    <strong><?php esc_html_e('Settings', 'ssgc'); ?></strong>
                </a>
                <span style="color: #666; margin-left: 10px;"><?php esc_html_e('Configure API keys and Smart Search connection', 'ssgc'); ?></span>
            </li>
        </ul>
    </div>
    
    <!-- Getting Started -->
    <?php if (empty($openai_key) || empty($smart_search_url)): ?>
    <div class="notice notice-info" style="margin: 20px 0;">
        <h3><?php esc_html_e('Getting Started', 'ssgc'); ?></h3>
        <p><?php esc_html_e('To start using your chatbot, you\'ll need to configure the following:', 'ssgc'); ?></p>
        <ol>
            <li><?php esc_html_e('Set up your OpenAI API key', 'ssgc'); ?></li>
            <li><?php esc_html_e('Configure Smart Search GraphQL endpoint', 'ssgc'); ?></li>
            <li><?php esc_html_e('Customize your chatbot persona (optional)', 'ssgc'); ?></li>
            <li><?php esc_html_e('Add the shortcode [smart_search_chatbot] to any page or post', 'ssgc'); ?></li>
        </ol>
        <p>
            <a href="<?php echo esc_url(admin_url('admin.php?page=ssgc-settings')); ?>" class="button button-primary">
                <?php esc_html_e('Configure Settings', 'ssgc'); ?>
            </a>
        </p>
    </div>
    <?php endif; ?>
    
    <!-- Usage Information -->
    <div class="card" style="max-width: 600px; margin: 20px 0;">
        <h3><?php esc_html_e('Usage', 'ssgc'); ?></h3>
        <p><?php esc_html_e('To display the chatbot on your website, use the following shortcode:', 'ssgc'); ?></p>
        <code style="background: #f1f1f1; padding: 8px 12px; border-radius: 4px; display: inline-block; font-family: monospace;">
            [smart_search_chatbot]
        </code>
        <p style="margin-top: 15px;">
            <small style="color: #666;">
                <?php esc_html_e('You can add this shortcode to any page, post, or widget where you want the chatbot to appear.', 'ssgc'); ?>
            </small>
        </p>
    </div>
    
    <!-- Support Information -->
    <div class="card" style="max-width: 600px; margin: 20px 0;">
        <h3><?php esc_html_e('Support & Documentation', 'ssgc'); ?></h3>
        <p><?php esc_html_e('For detailed documentation, troubleshooting, and support:', 'ssgc'); ?></p>
        <ul style="margin: 10px 0; padding-left: 20px;">
            <li><a href="https://github.com/bteinert/smart-search-chatbot" target="_blank" rel="noopener"><?php esc_html_e('GitHub Repository', 'ssgc'); ?></a></li>
            <li><?php esc_html_e('Plugin Version:', 'ssgc'); ?> <code><?php echo esc_html(defined('SSGC_VERSION') ? SSGC_VERSION : '1.3'); ?></code></li>
        </ul>
    </div>
</div>

<style>
.button-link {
    text-decoration: none;
    color: #2271b1;
    font-weight: 600;
}

.button-link:hover {
    color: #135e96;
}

.card {
    background: #fff;
    border: 1px solid #c3c4c7;
    border-radius: 4px;
    padding: 20px;
    box-shadow: 0 1px 1px rgba(0,0,0,.04);
}

.card h2.title {
    margin-top: 0;
    margin-bottom: 15px;
    font-size: 1.3em;
}

.card h3 {
    margin-top: 0;
    margin-bottom: 15px;
}

.form-table th {
    width: 150px;
    font-weight: 600;
}

.form-table td {
    padding-left: 20px;
}
</style>
