# OSSN Developer Guide for AI Coding Agents

This repository is the **Open Source Social Network (OSSN)** PHP codebase. This comprehensive guide helps AI agents be immediately productive in this social network platform.

## 1. System Architecture & Entry Points

### Main Entry Flow
- **`index.php`** (repo root): Public entrypoint that sets `OSSN_ALLOW_SYSTEM_START` and loads the bootstrap
  ```php
  define('OSSN_ALLOW_SYSTEM_START', TRUE);
  require_once('system/start.php');
  $handler = input('h'); // URL handler (e.g., 'home', 'login')
  $page = input('p');    // Page parameter
  echo ossn_load_page($handler, $page);
  ```

### Bootstrap Process
- **`libraries/ossn.lib.initialize.php`**: Core system initialization
  - Registers callbacks: `ossn_register_callback('ossn','init','ossn_initialize')`
  - Sets up routing, pages, actions, and menus
  - Example registrations:
    ```php
    ossn_register_action('user/login', ossn_route()->actions . 'user/login.php');
    ossn_register_page('home', 'ossn_user_pagehandler');
    ```

### Directory Structure & Responsibilities
```
├── classes/           # Core PHP classes (OssnSite, OssnUser, OssnDatabase)
├── libraries/         # Procedural helper functions (ossn_* prefixed)
├── components/        # Pluggable features (each has actions/, pages/, views/)
├── actions/           # Form handlers and API endpoints
├── configurations/    # Config templates and examples
├── themes/           # UI themes and templates
├── installation/     # Web installer
└── system/           # Core bootstrap and system files
```

## 2. Core Patterns & Conventions

### Naming Conventions
- **Classes**: `Ossn*` prefix (e.g., `OssnSite`, `OssnUser`, `OssnWall`)
- **Functions**: `ossn_*` prefix (e.g., `ossn_register_action`, `ossn_load_page`)
- **Components**: PascalCase folder names (e.g., `OssnWall`, `OssnPhotos`)

### Component Architecture
Each component follows this structure:
```
components/OssnWall/
├── ossn_com.php        # Component initialization
├── actions/            # Form handlers
├── classes/            # Component-specific classes
├── pages/              # Page handlers
├── views/              # Templates and UI
└── languages/          # Translations
```

**Example component initialization** (`components/OssnWall/ossn_com.php`):
```php
function ossn_wall() {
    // Register actions
    ossn_register_action('wall/post/a', __OSSN_WALL__ . 'actions/wall/post/home.php');
    
    // Register pages
    ossn_register_page('post', 'ossn_post_page');
    
    // Add CSS/JS
    ossn_extend_view('css/ossn.default', 'css/wall');
    ossn_extend_view('js/ossn.site', 'js/ossn_wall');
}
```

### Action Pattern
Actions are PHP scripts that handle form submissions and API calls:

**Example** (`actions/user/login.php`):
```php
// Input validation
$username = input('username');
$password = input('password');

if(empty($username) || empty($password)) {
    ossn_trigger_message(ossn_print('login:error'), 'error');
    redirect();
}

// Business logic
$login = new OssnUser();
$login->username = $username;
$login->password = $password;

if($login->Login()) {
    ossn_trigger_callback('login', 'success', $vars);
    redirect('home');
} else {
    ossn_trigger_message(ossn_print('login:error'), 'error');
    redirect(REF);
}
```

### Page Handler Pattern
Page handlers echo content and use layout functions:
```php
function ossn_user_pagehandler($handler, $page) {
    switch ($handler) {
        case 'home':
            if(!ossn_isLoggedin()) {
                redirect('login');
            }
            $title = ossn_print('news:feed');
            $contents['content'] = ossn_plugin_view('wall/pages/wall');
            $content = ossn_set_page_layout('newsfeed', $contents);
            echo ossn_view_page($title, $content);
            break;
    }
}
```

## 3. Database & Settings Management

### Site Settings API
**`classes/OssnSite.php`** provides the settings interface:
```php
// Get setting
$value = ossn_site_settings('site_name');

// Set setting (use this method)
$site = new OssnSite();
$site->setSetting('custom_setting', 'value');

// Get all settings (reserved names only by default)
$settings = $site->getAllSettings();
```

### Database Patterns
- Extend `OssnDatabase` for data operations
- Use parameterized queries through the class methods
- Config examples in `configurations/ossn.config.db.example.php`

## 4. Development Workflows

### Local Development Setup
```bash
# Quick development server (from repo root)
php -S localhost:8080 -t .

# Or place in web server document root
# Then visit: http://localhost/installation/index.php
```

### Component Development Checklist
1. **Create component folder**: `components/YourComponent/`
2. **Add initialization file**: `ossn_com.php`
3. **Register component functions**:
   ```php
   function your_component_init() {
       // Register actions, pages, views
       ossn_register_action('your/action', __YOUR_COMPONENT__ . 'actions/your/action.php');
   }
   ossn_register_callback('ossn', 'init', 'your_component_init');
   ```

### Testing & QA
- Manual testing via web interface
- See `TESTS.md` and `installation/tests/` for test utilities
- Follow **K&R coding style** (Kernighan & Ritchie variant)

## 5. Integration Points & Dependencies

### Caching
- **Memcached**: `classes/OssnMemcached.php` - Use `ossn_memcache_*` functions
- **Redis**: `classes/OssnRedis.php` - Use `ossn_redis_*` functions
- Cache settings managed in admin panel

### External Services
- **Mail**: `classes/OssnMail.php` - SMTP and mail queue management
- **JWT**: `classes/OssnJWT.php` - Token-based authentication
- **File handling**: `classes/OssnFile.php` - Upload and file management

### Routing & URLs
- **`libraries/ossn.lib.route.php`**: Path helpers and URL generation
- Use `ossn_route()` to get system paths:
  ```php
  $actions_path = ossn_route()->actions;
  $components_path = ossn_route()->com;
  ```

## 6. Safe Editing Guidelines

### Low-Risk Changes
✅ **Add new components** in `components/YourComponent/`
✅ **Use registration helpers** instead of editing core files:
   - `ossn_register_action()`, `ossn_register_page()`
   - `ossn_register_menu_item()`, `ossn_extend_view()`
✅ **Follow existing component patterns** (see `OssnWall`, `OssnChat`)
✅ **Use site settings API** for configuration

### High-Risk Areas
⚠️ **Core classes** (`classes/Ossn*.php`) - changes affect entire system
⚠️ **Bootstrap files** (`libraries/ossn.lib.initialize.php`, `system/start.php`)
⚠️ **Database schemas** - use upgrade scripts instead

## 7. Essential File References

| File | Purpose | When to Use |
|------|---------|-------------|
| `index.php` | Entry point & routing | Understanding request flow |
| `libraries/ossn.lib.initialize.php` | System bootstrap | Adding core registrations |
| `classes/OssnSite.php` | Site settings & DB | Managing configuration |
| `classes/OssnUser.php` | User management | Authentication/profiles |
| `components/OssnWall/` | Component example | Learning component structure |
| `actions/user/login.php` | Action example | Form handling patterns |
| `configurations/*.example.php` | Config templates | Setup & deployment |

## 8. Common Development Tasks

### Adding a New Action
1. Create file: `actions/component/actionname.php`
2. Register: `ossn_register_action('component/actionname', $path)`
3. Handle input: `$data = input('fieldname')`
4. Return response: `ossn_trigger_message()` + `redirect()`

### Adding a New Page
1. Create handler function
2. Register: `ossn_register_page('pagename', 'handler_function')`
3. Use: `ossn_view_page($title, $content)` in handler

### Extending Existing Components
- Use hooks: `ossn_add_hook('hook_name', 'type', 'callback_function')`
- Extend views: `ossn_extend_view('target_view', 'your_view')`
- Override with component priorities

---

**Need help with a specific area?** This guide covers the essentials. For deeper dives into themes, API endpoints, or advanced component development, ask for expansion on those topics.
