<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1"> 
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<?php
    $btn_text = get_theme_mod( 'ebd_header_btn_text', 'Book a Call' );
    $btn_link = get_theme_mod( 'ebd_header_btn_link', '#' );
?>

    <!-- TOPBAR -->
   <div class="ebd-topbar">
    <div class="ebd-container ebd-topbar-inner">
        <!-- Desktop content -->
        <div class="ebd-topbar-left ebd-topbar-desktop">
            <div class="ebd-topbar-item">
                <i class="ph-bold ph-map-pin"></i>
                <span>Springfield, IL</span>
            </div>
            <a href="tel:123456789" class="ebd-topbar-link">123 456 789</a>
        </div>
        <a href="#" class="ebd-topbar-link ebd-topbar-desktop">Client Login</a>

        <!-- Mobile only -->
        <div class="ebd-topbar-mobile">
            <?php echo esc_html( get_theme_mod( 'ebd_topbar_promo', 'Limited Spots Available' ) ); ?>
        </div>
    </div>
</div>
	

    <!-- NAVBAR -->
    <nav id="navbar" class="ebd-navbar">
        <div class="ebd-container ebd-navbar-inner">

            <!-- LOGO -->
            <?php if ( has_custom_logo() ) : ?>
                <?php
                    $custom_logo_id = get_theme_mod( 'custom_logo' );
                    $logo = wp_get_attachment_image_src( $custom_logo_id, 'full' );
                    echo '<a href="' . esc_url( home_url( '/' ) ) . '" class="ebd-logo"><img src="' . esc_url( $logo[0] ) . '" alt="' . get_bloginfo( 'name' ) . '"></a>';
                ?>
            <?php else : ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ebd-logo-text">
                    <?php bloginfo('name'); ?>
                </a>
            <?php endif; ?>

            <!-- DESKTOP NAV -->
            <div class="ebd-nav-desktop">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'ebd-nav-menu',
                    'fallback_cb'    => false,
                ) );
                ?>
                <a href="<?php echo esc_url( $btn_link ); ?>" class="ebd-nav-btn">
                    <?php echo esc_html( $btn_text ); ?>
                </a>
            </div>

            <!-- HAMBURGER -->
            <button id="menu-btn" class="ebd-hamburger" aria-label="Toggle menu">
                <i class="ph-bold ph-list"></i>
            </button>

        </div>
    </nav>

    <!-- MOBILE MENU -->
    <div id="mobile-menu" class="ebd-mobile-menu">
        <button id="close-btn" class="ebd-mobile-close">
            <i class="ph-bold ph-x"></i>
        </button>
        <?php
        wp_nav_menu( array(
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'ebd-mobile-nav',
            'fallback_cb'    => false,
        ) );
        ?>
        <a href="<?php echo esc_url( $btn_link ); ?>" class="ebd-mobile-btn">
            <?php echo esc_html( $btn_text ); ?>
        </a>
    </div>

    <script>
        const menuBtn = document.getElementById('menu-btn');
        const closeBtn = document.getElementById('close-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        function openMenu() {
            mobileMenu.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        }

        function closeMenu() {
            mobileMenu.classList.remove('is-open');
            document.body.style.overflow = '';
        }

        menuBtn.addEventListener('click', openMenu);
        closeBtn.addEventListener('click', closeMenu);
        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', closeMenu);
        });

        window.addEventListener('scroll', function() {
            const nav = document.getElementById('navbar');
            nav.classList.toggle('ebd-navbar-scrolled', window.scrollY > 50);
        });
    </script>
    <script>
  (function() {
    const updateLinks = () => {
      const globalUrl = "#";
      document.querySelectorAll('.booking-link, [data-type="booking"]').forEach(link => {
        link.href = globalUrl;
      });
    };

    // Run on initial load
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', updateLinks);
    } else {
      updateLinks();
    }
  })();
</script>