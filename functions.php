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
    wp_enqueue_style( 'ebd-style', get_stylesheet_uri(), array(), '2.0' );
    wp_enqueue_style( 'ebd-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400;1,700;1,900&display=swap', array(), null );
	wp_enqueue_script('tailwind-cdn', 'https://cdn.tailwindcss.com?plugins=typography', array(), null, false);	    
    wp_enqueue_script( 'phosphor-icons', 'https://unpkg.com/@phosphor-icons/web', array(), null, true );
}
add_action( 'wp_enqueue_scripts', 'ebd_enqueue_assets' );

/*
function theme_setup_scripts() {
    wp_add_inline_script( 'tailwind-cdn', "
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-bg':   '#020617',
                       
                         
                    },
                    fontFamily: { 
                        sans: ['Inter', 'sans-serif'] 
                    },
                }
            }
        }
    ");
}
 
add_action( 'wp_enqueue_scripts', 'theme_setup_scripts', 20 ); */

function ebd_fix_global_styles() { ?>
    <style id="ebd-root-override">
        /* intentionally empty — priority hook prevents WP global-styles from overriding WindPress */
    </style>
<?php }
add_action( 'wp_head', 'ebd_fix_global_styles', 999 );

function ebd_customize_register( $wp_customize ) {
    $wp_customize->add_section( 'ebd_header_settings', array( 'title' => 'Header/Footer Settings' ) );

    $wp_customize->add_setting( 'ebd_header_tagline', array( 'default' => 'Performance Coach' ) );
    $wp_customize->add_control( 'ebd_header_tagline_control', array(
        'label'    => 'Logo Tagline (text logo only)',
        'section'  => 'ebd_header_settings',
        'settings' => 'ebd_header_tagline',
    ) );

    $wp_customize->add_setting( 'ebd_header_btn_text', array( 'default' => 'Apply Now' ) );
    $wp_customize->add_control( 'ebd_header_btn_text_control', array(
        'label'    => 'Button Text',
        'section'  => 'ebd_header_settings',
        'settings' => 'ebd_header_btn_text',
    ) );

    $wp_customize->add_setting( 'ebd_header_btn_link', array( 'default' => '#apply' ) );
    $wp_customize->add_control( 'ebd_header_btn_link_control', array(
        'label'    => 'Button Link',
        'section'  => 'ebd_header_settings',
        'settings' => 'ebd_header_btn_link',
    ) );

    $wp_customize->add_setting( 'ebd_topbar_promo', array( 'default' => 'Limited Spots Available' ) );
    $wp_customize->add_control( 'ebd_topbar_promo_control', array(
        'label'    => 'Mobile Topbar Promo Text',
        'section'  => 'ebd_header_settings',
        'settings' => 'ebd_topbar_promo',
    ) );

    $wp_customize->add_setting( 'ebd_footer_desc', array( 'default' => 'Elevating founders and executives through radical clarity and scalable systems.' ) );
    $wp_customize->add_control( 'ebd_footer_desc_control', array(
        'label'    => 'Footer Description',
        'section'  => 'ebd_header_settings',
        'settings' => 'ebd_footer_desc',
    ) );

    $wp_customize->add_setting( 'ebd_footer_cta_heading', array( 'default' => 'The Next Step' ) );
    $wp_customize->add_control( 'ebd_footer_cta_heading_control', array(
        'label'    => 'Footer CTA Heading',
        'section'  => 'ebd_header_settings',
        'settings' => 'ebd_footer_cta_heading',
    ) );

    $wp_customize->add_setting( 'ebd_footer_cta_text', array( 'default' => 'Ready to get started? Reach out and let\'s talk.' ) );
    $wp_customize->add_control( 'ebd_footer_cta_text_control', array(
        'label'    => 'Footer CTA Text',
        'section'  => 'ebd_header_settings',
        'settings' => 'ebd_footer_cta_text',
    ) );
}
add_action( 'customize_register', 'ebd_customize_register' );

add_filter( 'windpress/content_paths', function( $paths ) {
    $paths[] = get_template_directory() . '/header.php';
    $paths[] = get_template_directory() . '/footer.php';
    $paths[] = get_template_directory() . '/single.php';
    $paths[] = get_template_directory() . '/page.php';
    $paths[] = get_template_directory() . '/index.php';
    $paths[] = get_template_directory() . '/front-page.php';
    return $paths;
} );

function ebd_remove_block_styles() {
    wp_dequeue_style( 'wp-block-library' );
    wp_dequeue_style( 'wp-block-library-theme' );
    wp_dequeue_style( 'classic-themes' );
    wp_dequeue_style( 'global-styles' );
}
add_action( 'wp_enqueue_scripts', 'ebd_remove_block_styles', 100 );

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
    <textarea name="ebd_head_code" rows="8" style="width:100%;font-family:monospace;"><?php echo esc_textarea($value); ?></textarea>
    <?php
}


// Footer box
function ebd_footer_code_callback($post) {
    $value = get_post_meta($post->ID, '_ebd_footer_code', true);
    ?>
    <p style="color:#666;font-size:12px;">Paste scripts or tracking code. Will be output before &lt;/body&gt;.</p>
    <textarea name="ebd_footer_code" rows="8" style="width:100%;font-family:monospace;"><?php echo esc_textarea($value); ?></textarea>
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