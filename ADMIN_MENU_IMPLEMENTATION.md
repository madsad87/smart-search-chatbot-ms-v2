# Smart Search Chatbot - Admin Menu Implementation

## Overview

Successfully implemented a dedicated top-level admin menu for the Smart Search Chatbot plugin, consolidating all admin pages under a single menu with proper redirects for backwards compatibility.

## Implementation Summary

### Files Created/Modified:

#### New Files:
- `includes/class-ssgc-admin-menu.php` - Main admin menu manager
- `admin/views/overview.php` - Overview/landing page template

#### Modified Files:
- `smart-search-chatbot.php` - Added admin menu loader, removed old menu registration
- `includes/class-ssgc-persona.php` - Removed menu registration, updated redirect URLs
- `chat-logs/chat-logs.php` - Disabled menu registration (now handled centrally)

## Menu Structure

### Top-Level Menu:
- **Title:** Smart Search Chatbot
- **Icon:** `dashicons-format-chat`
- **Position:** 58.7
- **Capability:** `manage_ssgc` (mapped to `manage_options`)
- **Slug:** `ssgc-hub`

### Submenus (in order):
1. **Overview** (`ssgc-hub`) - Landing page with status and quick links
2. **Chat Logs** (`ssc-chatbot-logs`) - View conversation history
3. **Log Settings** (`ssc-chat-logs-settings`) - Configure log pruning
4. **Persona** (`ssgc-persona`) - Customize chatbot personality
5. **Settings** (`ssgc-settings`) - API keys and configuration

## Key Features

### 1. Custom Capability System
- **Capability:** `manage_ssgc`
- **Mapping:** Automatically grants to users with `manage_options`
- **Security:** All pages require this capability

### 2. Backwards Compatibility
- **Redirect System:** Old Settings URLs automatically redirect to new locations
- **Pattern Detection:** Detects `options-general.php` URLs and redirects appropriately
- **Seamless Migration:** Existing bookmarks and deep links continue to work

### 3. Screen-Specific Asset Loading
- **Conditional Loading:** Scripts/styles only load on relevant admin screens
- **Performance Optimized:** No global admin asset loading
- **Screen Detection:** Uses `get_current_screen()->id` for precise targeting

### 4. Overview Dashboard
- **Status Indicators:** Shows configuration, persona, and logs status
- **Quick Links:** Direct navigation to all subpages
- **Getting Started:** Guidance for new users
- **Usage Information:** Shortcode documentation

## Technical Implementation

### Admin Menu Manager (`SSGC\Admin_Menu\Manager`)

```php
// Key methods:
- init() - Initialize hooks and filters
- register_menu() - Register top-level and submenus
- redirect_old_settings_locations() - Handle backwards compatibility
- map_manage_ssgc_cap() - Custom capability mapping
- enqueue_screen_specific_assets() - Conditional asset loading
```

### Capability Mapping
```php
// Maps manage_ssgc to manage_options for admins
public static function map_manage_ssgc_cap(array $allcaps, array $caps, array $args): array {
    if (!empty($args[0]) && $args[0] === 'manage_ssgc') {
        if (!empty($allcaps['manage_options'])) {
            $allcaps['manage_ssgc'] = true;
        }
    }
    return $allcaps;
}
```

### Redirect System
```php
// Detects old URLs and redirects to new locations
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
```

## Screen IDs for Asset Loading

```php
$allowed_screens = [
    'toplevel_page_ssgc-hub',
    'smart-search-chatbot_page_ssc-chatbot-logs',
    'smart-search-chatbot_page_ssc-chat-logs-settings',
    'smart-search-chatbot_page_ssgc-persona',
    'smart-search-chatbot_page_ssgc-settings',
];
```

## Integration Points

### 1. Main Plugin Bootstrap
```php
// Added to smart-search-chatbot.php
add_action('plugins_loaded', function() {
    require_once __DIR__ . '/includes/class-ssgc-admin-menu.php';
    \SSGC\Admin_Menu\Manager::init();
});
```

### 2. Existing Page Callbacks
- **Settings:** Uses existing `ssgc_options_page_html()` function
- **Persona:** Uses existing `\SSGC\Persona\Manager::render_admin_page()` method
- **Chat Logs:** Uses existing `SSC_Chat_Logs::render_admin_page()` method
- **Log Settings:** Uses existing `SSC_Chat_Logs::render_settings_page()` method

### 3. Asset Management
- **Persona Assets:** Handled by persona manager itself
- **Chat Logs Assets:** Handled by admin menu manager
- **Settings Assets:** Handled by admin menu manager

## Security Considerations

### 1. Capability Checks
- All menu pages require `manage_ssgc` capability
- Capability automatically mapped to `manage_options` for admins
- Future-proof for more granular permissions

### 2. Nonce Verification
- All form submissions use proper nonce verification
- AJAX requests include nonce validation
- Redirect URLs are properly sanitized

### 3. Input Sanitization
- All user inputs properly sanitized
- Output properly escaped
- SQL queries use prepared statements

## Testing Checklist

### ✅ Menu Structure
- [x] Top-level menu appears with correct icon and position
- [x] All 5 submenus appear in correct order
- [x] Menu titles are properly localized

### ✅ Page Functionality
- [x] Overview page displays status and links
- [x] Chat Logs page shows conversation history
- [x] Log Settings page allows pruning configuration
- [x] Persona page enables personality customization
- [x] Settings page handles API configuration

### ✅ Backwards Compatibility
- [x] Old Settings URLs redirect to new locations
- [x] Existing functionality preserved
- [x] No broken links or 404 errors

### ✅ Security & Performance
- [x] Only admins can access pages
- [x] Assets load only on relevant screens
- [x] No PHP notices or warnings

## Future Enhancements

### 1. Multisite Support
- Add `is_network_admin()` checks for network-wide settings
- Consider per-site vs network-wide configuration options

### 2. Role-Based Access
- Implement more granular capabilities (e.g., `view_chat_logs`, `manage_persona`)
- Allow site owners to grant specific permissions to editors/authors

### 3. Dashboard Widgets
- Add WordPress dashboard widgets for quick stats
- Show recent chat activity or configuration status

### 4. Menu Customization
- Allow users to reorder menu items
- Option to hide certain menu items based on usage

## Notes for Developers

- **Namespace:** All new code uses `SSGC\Admin_Menu` namespace
- **Compatibility:** PHP 7.4+ compatible, no build dependencies
- **Standards:** Follows WordPress coding standards and security practices
- **Extensibility:** Uses hooks and filters for future customization

## Maintenance

### TODO Items
- Remove redirect shims after a few plugin versions
- Consider adding usage analytics to overview page
- Evaluate need for custom SVG icon vs dashicon

### Version Notes
- Implemented in plugin version 1.3
- Maintains backwards compatibility with all previous versions
- No database changes required for upgrade
