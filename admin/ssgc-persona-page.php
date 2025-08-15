<?php
/**
 * Admin page template for SSGC Persona settings
 */

if (!defined('ABSPATH')) {
    exit;
}

// Get current settings
$persona_manager = new \SSGC\Persona\Manager();
$settings = $persona_manager->get_settings();

// Handle messages
$message = $_GET['message'] ?? '';
$message_text = '';
$message_class = '';

switch ($message) {
    case 'saved':
        $message_text = 'Persona settings saved successfully.';
        $message_class = 'notice-success';
        break;
    case 'reset':
        $message_text = 'Persona settings reset to defaults.';
        $message_class = 'notice-success';
        break;
    case 'error':
        $message_text = 'Error saving persona settings.';
        $message_class = 'notice-error';
        break;
}
?>

<div class="wrap">
    <h1>Smart Search Chatbot Persona</h1>
    
    <?php if ($message_text): ?>
        <div class="notice <?php echo esc_attr($message_class); ?> is-dismissible">
            <p><?php echo esc_html($message_text); ?></p>
        </div>
    <?php endif; ?>
    
    <p>Configure how your chatbot responds to users. The persona defines the chatbot's voice, style, and behavior.</p>
    
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" id="ssgc-persona-form">
        <?php wp_nonce_field(\SSGC\Persona\Manager::NONCE_SAVE, \SSGC\Persona\Manager::NONCE_SAVE); ?>
        <input type="hidden" name="action" value="ssgc_persona_save">
        
        <table class="form-table" role="presentation">
            <tbody>
                <!-- Persona Instructions -->
                <tr>
                    <th scope="row">
                        <label for="persona-instructions">Persona Instructions</label>
                    </th>
                    <td>
                        <textarea 
                            id="persona-instructions" 
                            name="instructions" 
                            rows="10" 
                            cols="50" 
                            class="large-text"
                            placeholder="<?php echo esc_attr(\SSGC\Persona\Manager::get_defaults()['instructions']); ?>"
                            maxlength="10000"
                        ><?php echo esc_textarea($settings['instructions']); ?></textarea>
                        <p class="description">
                            Define your chatbot's personality, voice, and behavior. Maximum 10,000 characters.
                            <span id="char-count" style="float: right; color: #666;"></span>
                        </p>
                    </td>
                </tr>
                
                <!-- Response Style Section -->
                <tr>
                    <th scope="row">Response Style</th>
                    <td>
                        <fieldset>
                            <legend class="screen-reader-text">Response Style Options</legend>
                            
                            <!-- Format -->
                            <p>
                                <label for="format-select"><strong>Format:</strong></label><br>
                                <select id="format-select" name="format">
                                    <option value="auto" <?php selected($settings['format'], 'auto'); ?>>Auto</option>
                                    <option value="bullets" <?php selected($settings['format'], 'bullets'); ?>>Bullets</option>
                                    <option value="paragraphs" <?php selected($settings['format'], 'paragraphs'); ?>>Short paragraphs</option>
                                    <option value="qa" <?php selected($settings['format'], 'qa'); ?>>Q&A</option>
                                </select>
                            </p>
                            
                            <!-- Length -->
                            <p>
                                <strong>Length:</strong><br>
                                <label>
                                    <input type="radio" name="length" value="short" <?php checked($settings['length'], 'short'); ?>>
                                    Short (~120-180 words)
                                </label><br>
                                <label>
                                    <input type="radio" name="length" value="medium" <?php checked($settings['length'], 'medium'); ?>>
                                    Medium (~300 words)
                                </label><br>
                                <label>
                                    <input type="radio" name="length" value="long" <?php checked($settings['length'], 'long'); ?>>
                                    Long (~600 words)
                                </label>
                            </p>
                            
                            <!-- Citations -->
                            <p>
                                <label>
                                    <input type="checkbox" name="citations" value="1" <?php checked($settings['citations']); ?>>
                                    Show source links when context is used
                                </label>
                            </p>
                            
                            <!-- Refusal Policy -->
                            <p>
                                <label>
                                    <input type="checkbox" name="refusal_policy" value="1" <?php checked($settings['refusal_policy']); ?>>
                                    Politely decline if answer isn't in indexed content
                                </label>
                            </p>
                        </fieldset>
                    </td>
                </tr>
                
                <!-- Preview Section -->
                <tr>
                    <th scope="row">Preview</th>
                    <td>
                        <fieldset>
                            <legend class="screen-reader-text">Test Persona</legend>
                            <p>
                                <input 
                                    type="text" 
                                    id="preview-prompt" 
                                    placeholder="Try a question..." 
                                    class="regular-text"
                                    maxlength="500"
                                >
                                <button type="button" id="test-persona-btn" class="button">Test Persona</button>
                            </p>
                            <div id="preview-result" style="display: none;">
                                <div id="preview-text" style="background: #f9f9f9; border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 4px; white-space: pre-wrap;"></div>
                                <div id="preview-stats" style="font-size: 12px; color: #666; text-align: right;"></div>
                            </div>
                            <div id="preview-loading" style="display: none; color: #666; font-style: italic;">
                                Testing persona...
                            </div>
                            <div id="preview-error" style="display: none; color: #d63638; font-style: italic;"></div>
                        </fieldset>
                    </td>
                </tr>
            </tbody>
        </table>
        
        <p class="submit">
            <input type="submit" name="submit" id="submit" class="button button-primary" value="Save Persona">
            <input type="submit" name="reset_defaults" class="button button-secondary" value="Reset to recommended" 
                   onclick="return confirm('Are you sure you want to reset to default settings? This will overwrite your current persona.');">
        </p>
        
        <?php if (!empty($settings['last_saved'])): ?>
            <p style="color: #666; font-style: italic;">
                Last saved: <?php echo esc_html($settings['last_saved']); ?>
            </p>
        <?php endif; ?>
    </form>
</div>

<style>
/* Custom styles for persona page */
#persona-instructions {
    font-family: Consolas, Monaco, monospace;
    font-size: 13px;
    line-height: 1.4;
}

#preview-result {
    margin-top: 10px;
}

#preview-text {
    max-height: 300px;
    overflow-y: auto;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    line-height: 1.5;
}

#preview-stats {
    background: #f0f0f1;
    padding: 5px 10px;
    border-radius: 12px;
    display: inline-block;
    margin-top: 5px;
}

.form-table th {
    width: 200px;
}

.form-table td fieldset p {
    margin: 8px 0;
}

.form-table td fieldset p:first-child {
    margin-top: 0;
}

#test-persona-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

#char-count {
    font-size: 12px;
}

#char-count.warning {
    color: #d63638;
    font-weight: bold;
}
</style>
