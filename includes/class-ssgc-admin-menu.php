<?php
/**
 * SSGC Admin Menu Manager
 * 
 * Handles the top-level admin menu and subpages for Smart Search Chatbot.
 */

namespace SSGC\Admin_Menu;

defined('ABSPATH') || exit;

class Manager {
    
    /**
     * Initialize the admin menu manager
     */
    public static function init(): void {
        add_action('admin_menu', [__CLASS__, 'register_menu']);
        add_action('admin_init', [__CLASS__, 'redirect_old_settings_locations']);
        add_filter('user_has_cap', [__CLASS__, 'map_manage_ssgc_cap'], 10, 3);
        add_action('admin_enqueue_scripts', [__CLASS__, 'enqueue_screen_specific_assets']);
    }
    
    /**
     * Register the top-level menu and submenus
     */
    public static function register_menu(): void {
        // Top-level menu
        add_menu_page(
            __('Smart Search Chatbot', 'ssgc'),
            __('Smart Search Chatbot', 'ssgc'),
            'manage_ssgc',
            'ssgc-hub',
            [__CLASS__, 'render_overview'],
            'dashicons-format-chat',
            58.7
        );
        
        // Submenus in specified order
        
        // 1. Overview (keep visible as first child)
        add_submenu_page(
            'ssgc-hub',
            __('Overview', 'ssgc'),
            __('Overview', 'ssgc'),
            'manage_ssgc',
            'ssgc-hub',
            [__CLASS__, 'render_overview']
        );
        
        // 2. Chat Logs
        add_submenu_page(
            'ssgc-hub',
            __('Chat Logs', 'ssgc'),
            __('Chat Logs', 'ssgc'),
            'manage_ssgc',
            'ssc-chatbot-logs',
            [__CLASS__, 'render_chat_logs']
        );
        
        // 3. Log Settings
        add_submenu_page(
            'ssgc-hub',
            __('Log Settings', 'ssgc'),
            __('Log Settings', 'ssgc'),
            'manage_ssgc',
            'ssc-chat-logs-settings',
            [__CLASS__, 'render_log_settings']
        );
        
        // 4. Persona
        add_submenu_page(
            'ssgc-hub',
            __('Persona', 'ssgc'),
            __('Persona', 'ssgc'),
            'manage_ssgc',
            'ssgc-persona',
            [__CLASS__, 'render_persona']
        );
        
        // 5. Settings
        add_submenu_page(
            'ssgc-hub',
            __('Settings', 'ssgc'),
            __('Settings', 'ssgc'),
            'manage_ssgc',
            'ssgc-settings',
            [__CLASS__, 'render_settings']
        );
    }
    
    /**
     * Render the overview page
     */
    public static function render_overview(): void {
        require_once plugin_dir_path(dirname(__FILE__)) . 'admin/views/overview.php';
    }
    
    /**
     * Render chat logs page using existing callback
     */
    public static function render_chat_logs(): void {
        global $ssc_chat_logs;
        if (isset($ssc_chat_logs) && method_exists($ssc_chat_logs, 'render_admin_page')) {
            $ssc_chat_logs->render_admin_page();
        } else {
            echo '<div class="wrap"><h1>Chat Logs</h1><p>Chat logs functionality not available.</p></div>';
        }
    }
    
    /**
     * Render log settings page using existing callback
     */
    public static function render_log_settings(): void {
        global $ssc_chat_logs;
        if (isset($ssc_chat_logs) && method_exists($ssc_chat_logs, 'render_settings_page')) {
            $ssc_chat_logs->render_settings_page();
        } else {
            echo '<div class="wrap"><h1>Log Settings</h1><p>Log settings functionality not available.</p></div>';
        }
    }
    
    /**
     * Render persona page using existing callback
     */
    public static function render_persona(): void {
        if (class_exists('\SSGC\Persona\Manager')) {
            $persona_manager = new \SSGC\Persona\Manager();
            $persona_manager->render_admin_page();
        } else {
            echo '<div class="wrap"><h1>Persona</h1><p>Persona functionality not available.</p></div>';
        }
    }
    
    /**
     * Render settings page using existing callback
     */
    public static function render_settings(): void {
        if (function_exists('ssgc_options_page_html')) {
            ssgc_options_page_html();
        } else {
            echo '<div class="wrap"><h1>Settings</h1><p>Settings functionality not available.</p></div>';
        }
    }
    
    /**
     * Map custom capability to manage_options by default (admins keep access)
     */
    public static function map_manage_ssgc_cap(array $allcaps, array $caps, array $args): array {
        if (!empty($args[0]) && $args[0] === 'manage_ssgc') {
            if (!empty($allcaps['manage_options'])) {
                $allcaps['manage_ssgc'] = true;
            }
        }
        return $allcaps;
    }
    
    /**
     * Redirect old Settings URLs to new locations
     */
    public static function redirect_old_settings_locations(): void {
        if (empty($_GET['page'])) {
            return;
        }
        
        $page = sanitize_text_field(wp_unslash($_GET['page']));
        
        // Check if we're coming from options-general.php (old Settings location)
        $old_under_settings = isset($_SERVER['REQUEST_URI']) && 
                             strpos($_SERVER['REQUEST_URI'], 'options-general.php') !== false;
        
        if ($old_under_settings) {
            $redirect_map = [
                'ssgc-settings' => 'ssgc-settings',
                'ssgc-persona' => 'ssgc-persona',
                'ssc-chatbot-logs' => 'ssc-chatbot-logs',
                'ssc-chat-logs-settings' => 'ssc-chat-logs-settings',
            ];
            
            if (isset($redirect_map[$page])) {
                wp_safe_redirect(admin_url('admin.php?page=' . $redirect_map[$page]));
                exit;
            }
        }
    }
    
    /**
     * Enqueue scripts and styles only on our plugin screens
     */
    public static function enqueue_screen_specific_assets($hook): void {
        $screen = get_current_screen();
        if (!$screen) {
            return;
        }
        
        $allowed_screens = [
            'toplevel_page_ssgc-hub',
            'smart-search-chatbot_page_ssc-chatbot-logs',
            'smart-search-chatbot_page_ssc-chat-logs-settings',
            'smart-search-chatbot_page_ssgc-persona',
            'smart-search-chatbot_page_ssgc-settings',
        ];
        
        if (in_array($screen->id, $allowed_screens, true)) {
            // Enqueue admin assets for our screens
            
            // Settings page specific assets
            if ($screen->id === 'smart-search-chatbot_page_ssgc-settings') {
                wp_enqueue_script('ssgc-admin', SSGC_PLUGIN_URL . 'admin.js', [], SSGC_VERSION, true);
            }
            
            // Chat logs page specific assets
            if ($screen->id === 'smart-search-chatbot_page_ssc-chatbot-logs') {
                wp_enqueue_style('ssc-chat-logs-style', SSGC_PLUGIN_URL . 'chat-logs/admin-style.css');
                wp_enqueue_script('ssc-chat-logs-script', SSGC_PLUGIN_URL . 'chat-logs/admin-page.js', ['jquery'], SSGC_VERSION, true);
                wp_localize_script('ssc-chat-logs-script', 'sscChatLogs', [
                    'ajaxUrl' => admin_url('admin-ajax.php'),
                    'nonce' => wp_create_nonce('ssc_delete_log_nonce'),
                ]);
            }
            
            // Persona page assets are handled by the persona manager itself
        }
    }
}
