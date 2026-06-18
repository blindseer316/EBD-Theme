<?php
/**
 * EarthbreakDesigns Base Theme Functions
 */

function ebd_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    register_nav_menus( array(
        'primary' => 'Primary Menu',
        'footer'  => 'Footer Menu',
    ) );
}
add_action( 'after_setup_theme', 'ebd_theme_setup' );

function ebd_enqueue_assets() {
    wp_enqueue_style( 'ebd-style', get_stylesheet_uri(), array(), '3.6' );
    wp_enqueue_style( 'ebd-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap', array(), null );
	wp_enqueue_script( 'tailwind-v4', 'https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4', array(), null, false );
    wp_enqueue_script( 'phosphor-icons', 'https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.2/src/index.js', array(), null, true );
}
add_action( 'wp_enqueue_scripts', 'ebd_enqueue_assets' );
 

function ebd_remove_block_styles() {
    wp_dequeue_style( 'wp-block-library' );
    wp_dequeue_style( 'wp-block-library-theme' );
    wp_dequeue_style( 'classic-themes' );
    wp_dequeue_style( 'global-styles' );
}
add_action( 'wp_enqueue_scripts', 'ebd_remove_block_styles', 100 );

/*** Custom Code Meta Boxes */

// Register the meta boxes
function ebd_register_code_meta_boxes() {
    add_meta_box(
        'ebd_head_code',
        'Custom Head Code (injected inside <head>)',
        'ebd_head_code_callback',
        ['post', 'page'],
        'normal',
        'low'
    );
    add_meta_box(
        'ebd_footer_code',
        'Custom Footer Code (injected before </body>)',
        'ebd_footer_code_callback',
        ['post', 'page'],
        'normal',
        'low'
    );
}
add_action('add_meta_boxes', 'ebd_register_code_meta_boxes');


// Head box
function ebd_head_code_callback($post) {
    wp_nonce_field('ebd_code_save', 'ebd_code_nonce');
    $value = get_post_meta($post->ID, '_ebd_head_code', true);
    ?>
    <p style="color:#666;font-size:12px;">Paste CSS, meta tags, or scripts. Will be output inside &lt;head&gt;.</p>
    <textarea name="ebd_head_code" rows="8" style="width:100%;font-family:monospace;" onkeydown="event.stopPropagation();"><?php echo esc_textarea($value); ?></textarea>
    <?php
}


// Footer box
function ebd_footer_code_callback($post) {
    $value = get_post_meta($post->ID, '_ebd_footer_code', true);
    ?>
    <p style="color:#666;font-size:12px;">Paste scripts or tracking code. Will be output before &lt;/body&gt;.</p>
    <textarea name="ebd_footer_code" rows="8" style="width:100%;font-family:monospace;" onkeydown="event.stopPropagation();"><?php echo esc_textarea($value); ?></textarea>
    <?php
}


// Save
function ebd_save_code_meta_boxes($post_id) {
    if (!isset($_POST['ebd_code_nonce']) || !wp_verify_nonce($_POST['ebd_code_nonce'], 'ebd_code_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['ebd_head_code'])) {
        update_post_meta($post_id, '_ebd_head_code', wp_unslash($_POST['ebd_head_code']));
    }
    if (isset($_POST['ebd_footer_code'])) {
        update_post_meta($post_id, '_ebd_footer_code', wp_unslash($_POST['ebd_footer_code']));
    }
}
add_action('save_post', 'ebd_save_code_meta_boxes');


// Inject into <head>
function ebd_inject_head_code() {
    if (is_singular()) {
        $code = get_post_meta(get_the_ID(), '_ebd_head_code', true);
        if ($code) echo "\n" . $code . "\n";
    }
}
add_action('wp_head', 'ebd_inject_head_code', 99);


// Inject before </body>
function ebd_inject_footer_code() {
    if (is_singular()) {
        $code = get_post_meta(get_the_ID(), '_ebd_footer_code', true);
        if ($code) echo "\n" . $code . "\n";
    }
}
add_action('wp_footer', 'ebd_inject_footer_code', 99);

/** Theme Options */


/**
 * Tailwind CDN Management Page
 */
/**
 * 1. Create the Theme Options Menu
 */
function ebd_register_theme_options_menu() {
    add_theme_page(
        'Theme Options',      
        'Theme Options',      
        'manage_options',     
        'ebd-theme-options',  
        'ebd_theme_options_render' 
    );
}
add_action('admin_menu', 'ebd_register_theme_options_menu');

/**
 * 2. Register Settings
 */
function ebd_register_settings() {
    register_setting('ebd_options_group', 'ebd_disabled_pages');
    register_setting('ebd_options_group', 'ebd_tailwind_mode');
    register_setting('ebd_options_group', 'ebd_use_compiled_css'); // Global CSS Toggle
}
add_action('admin_init', 'ebd_register_settings');

/**
 * 3. Render the Options Page
 */
function ebd_theme_options_render() {
    // Get all pages, including private ones, to ensure they show up in the list
    $pages = get_pages(array('post_status' => 'publish,private'));
    $disabled_ids = get_option('ebd_disabled_pages', array());
    if (!is_array($disabled_ids)) { $disabled_ids = array(); }
    
    $mode = get_option('ebd_tailwind_mode', 'disable_on');
    $use_compiled = get_option('ebd_use_compiled_css', '0');
    ?>
    <div class="wrap">
        <h1>Theme Configuration</h1>
        <form method="post" action="options.php">
            <?php settings_fields('ebd_options_group'); ?>
            
            <h2 class="title">Production Assets</h2>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row">Compiled Tailwind CSS</th>
                    <td>
                        <label>
                            <input type="checkbox" name="ebd_use_compiled_css" value="1" <?php checked($use_compiled, '1'); ?>>
                            Load <code>/dist/twstyles.css</code> globally.
                        </label>
                        <p class="description">Check this once you have run your build command and are ready to use production CSS.</p>
                    </td>
                </tr>
            </table>

            <hr>

            <h2 class="title">Tailwind CDN Control</h2>
            <p>Define which pages should use the runtime Tailwind CDN.</p>
            
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row">CDN Strategy</th>
                    <td>
                        <select name="ebd_tailwind_mode">
                            <option value="disable_on" <?php selected($mode, 'disable_on'); ?>>Disable CDN on SELECTED pages (Default: Load everywhere)</option>
                            <option value="enable_only_on" <?php selected($mode, 'enable_only_on'); ?>>Load CDN ONLY on SELECTED pages (Default: Disabled everywhere)</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Select Pages</th>
                    <td>
                        <div style="max-height: 300px; overflow-y: auto; border: 1px solid #c3c4c7; padding: 15px; background: #fff; border-radius: 4px; max-width: 600px;">
                            <?php if ( $pages ) : ?>
                                <?php foreach ($pages as $page) : ?>
                                    <label style="display: block; margin-bottom: 8px; font-size: 13px;">
                                        <input type="checkbox" name="ebd_disabled_pages[]" value="<?php echo $page->ID; ?>" <?php checked(in_array($page->ID, $disabled_ids)); ?>>
                                        <?php echo esc_html($page->post_title); ?> 
                                        <code style="color: #646970; background: #f0f0f1; padding: 1px 4px; font-size: 11px; margin-left: 5px;">ID: <?php echo $page->ID; ?></code>
                                    </label>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <p>No pages found.</p>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            </table>

            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

/**
 * 4. Logic: Global Compiled CSS Toggle
 */
function eb_enqueue_tailwind_styles() {
    if ( get_option('ebd_use_compiled_css') === '1' ) {
        wp_enqueue_style( 
            'eb-tailwind', 
            get_template_directory_uri() . '/dist/twstyles.css', 
            array(), 
            '1.1', 
            'all' 
        );
    }
}
add_action( 'wp_enqueue_scripts', 'eb_enqueue_tailwind_styles' );

/**
 * 5. Logic: Dynamic Tailwind CDN Unloader

 * Conditionally loads the CDN and injects the v4 CSS tokens/prose.
 */
 /**
 * 5. Logic: Dynamic Tailwind CDN Unloader
 * Evaluates during wp_enqueue_scripts. If active, schedules the CSS injection.
 */
function ebd_evaluate_tailwind_cdn() {
    if (is_admin()) return;

    $current_page_id = get_queried_object_id();
    $target_ids = get_option('ebd_disabled_pages', array());
    if (!is_array($target_ids)) { $target_ids = array(); }

    $mode = get_option('ebd_tailwind_mode', 'disable_on');
    $is_tailwind_active = true;

    // Check the logic
    if ($mode === 'disable_on') {
        if (in_array($current_page_id, $target_ids)) {
            $is_tailwind_active = false;
        }
    } else { // 'enable_only_on'
        if (!in_array($current_page_id, $target_ids)) {
            $is_tailwind_active = false;
        }
    }

    // Action A: Dequeue the script if Tailwind should be off
    if (!$is_tailwind_active) {
        wp_dequeue_script('tailwind-v4'); 
    } else {
        // Action B: If it stays active, hook the style block to print in wp_head
        add_action('wp_head', 'ebd_inject_tailwind_styles', 101);
    }
}
// Hook at priority 99 so it runs AFTER your initial ebd_enqueue_assets function
add_action('wp_enqueue_scripts', 'ebd_evaluate_tailwind_cdn', 99);


/**
 * 6. Logic: Inject Tailwind v4 CSS Configuration Block
 * Only runs if ebd_evaluate_tailwind_cdn() keeps the script active.
 */
function ebd_inject_tailwind_styles() {
    ?>
    <style type="text/tailwindcss">
        /* 1. THEME TOKENS */
        @theme {
            --font-sans: "Inter", sans-serif;

            --color-primary: #22d3ee;        
            --color-primary-alt: #3b82f6;    
            --color-primary-dark: #020617;   
            --color-secondary: #0f172a;      
            --color-accent: #facc15;         
            --color-accent-hover: #eab308;   

            --color-page: #020617;
            --color-surface: #0f172a;
            --color-border: #1e293b;         
            --color-border-mid: #334155;     
            
            --color-heading: #f8fafc;        
            --color-copy: #94a3b8;           
            --color-muted: #64748b;          
        }

        /* 2. BASE TYPOGRAPHY */
        @layer base {
            h1 { @apply text-[clamp(48px,6vw,72px)] leading-[1.05] tracking-[-0.04em]; }
            h2 { @apply text-[clamp(32px,4vw,48px)] leading-[1.1] tracking-[-0.03em]; }
            .lead-text { @apply text-[clamp(20px,2.5vw,28px)] tracking-[-0.02em]; }
        }

        /* 3. CUSTOM PROSE (BLOG CONTENT) */
        @layer components {
            .prose {
                @apply text-copy text-[17px] leading-relaxed mx-auto;
            }
            .prose h2, .prose h3, .prose h4 {
                @apply text-heading font-bold mt-12 mb-6 tracking-tight;
            }
            .prose h2 { @apply text-3xl; }
            .prose h3 { @apply text-2xl; }
            .prose p { @apply mb-6; }
            
            .prose ul { @apply list-none space-y-3 mb-8; }
            .prose li { @apply relative pl-6; }
            .prose li::before {
                content: "→";
                @apply absolute left-0 text-primary font-bold;
            }

            .prose a {
                @apply text-heading font-semibold border-b border-primary/30 hover:border-primary hover:text-primary transition-colors;
            }
            .prose blockquote {
                @apply border-l-4 border-primary pl-6 py-2 my-10 italic text-heading bg-surface/50 rounded-r-xl;
            }
        }
    </style>
    <?php
}
