<footer class="ebd-footer">
        <div class="ebd-footer-glow"></div>

        <div class="ebd-container ebd-footer-inner">
            <div class="ebd-footer-grid">

                <div class="ebd-footer-brand">
                    <?php if ( has_custom_logo() ) : ?>
                        <?php
                            $custom_logo_id = get_theme_mod( 'custom_logo' );
                            $logo = wp_get_attachment_image_src( $custom_logo_id, 'full' );
                            echo '<a href="' . esc_url( home_url( '/' ) ) . '"><img src="' . esc_url( $logo[0] ) . '" alt="' . get_bloginfo( 'name' ) . '" class="ebd-footer-logo"></a>';
                        ?>
                    <?php else : ?>
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ebd-footer-logo-text">
                            <?php bloginfo('name'); ?>
                        </a>
                    <?php endif; ?>
                    <p class="ebd-footer-desc">
                        <?php echo esc_html( get_theme_mod( 'ebd_footer_desc', 'Elevating founders and executives through radical clarity and scalable systems.' ) ); ?>
                    </p>
                    <div class="ebd-footer-social">
                        <a href="#" class="ebd-social-link"><i class="ph-fill ph-linkedin-logo"></i></a>
                        <a href="#" class="ebd-social-link"><i class="ph-fill ph-instagram-logo"></i></a>
                        <a href="#" class="ebd-social-link"><i class="ph-fill ph-twitter-logo"></i></a>
                    </div>
                </div>

                <div class="ebd-footer-col">
                    <h4 class="ebd-footer-heading">Navigation</h4>
                    <?php
                    if ( has_nav_menu( 'footer' ) ) {
                        wp_nav_menu( array(
                            'theme_location' => 'footer',
                            'container'      => false,
                            'menu_class'     => 'ebd-footer-nav',
                        ) );
                    } else {
                        echo '<ul class="ebd-footer-nav">';
                        echo '<li><a href="/">Home</a></li>';
                        echo '<li><a href="#">About</a></li>';
                        echo '<li><a href="/blog">Blog</a></li>';
                        echo '<li><a href="/contact">Contact</a></li>';
                        echo '</ul>';
                    }
                    ?>
                </div>

                <div class="ebd-footer-col">
                    <h4 class="ebd-footer-heading">Resources</h4>
                    <ul class="ebd-footer-nav">
                        <li><a href="/privacy-policy">Privacy Policy</a></li>
                        <li><a href="/terms-and-conditions">Terms & Conditions</a></li>
                        <li><a href="/blog">Blog</a></li>
                        <li><a href="/contact">Contact</a></li>
                    </ul>
                </div>

                <div class="ebd-footer-col">
                    <h4 class="ebd-footer-heading">
                        <?php echo esc_html( get_theme_mod( 'ebd_footer_cta_heading', 'The Next Step' ) ); ?>
                    </h4>
                    <p class="ebd-footer-cta-text">
                        <?php echo esc_html( get_theme_mod( 'ebd_footer_cta_text', 'Ready to get started? Reach out and let\'s talk.' ) ); ?>
                    </p>
                    <?php $btn_link = get_theme_mod( 'ebd_header_btn_link', '#' ); ?>
                    <a href="<?php echo esc_url( $btn_link ); ?>" class="ebd-footer-cta-link">
                        <span><?php echo esc_html( get_theme_mod( 'ebd_header_btn_text', 'Book Free Call' ) ); ?><i class="ph-bold ph-arrow-right"></i></span>
                        
                    </a>
                </div>

            </div>

            <div class="ebd-footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
                <div class="ebd-footer-credit">
                    <span>Built with</span>
                    <i class="ph-fill ph-heart"></i>
                    <span>by EarthbreakDesigns</span>
                </div>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>