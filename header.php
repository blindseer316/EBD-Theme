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

<!-- Mobile Navigation Menu -->
<div id="mobileMenu" class="fixed inset-0 z-[70] bg-page opacity-0 pointer-events-none flex flex-col items-center justify-center space-y-8 lg:hidden">
        <button onclick="toggleMobileMenu()" class="absolute top-6 right-6 text-heading hover:text-primary transition-colors z-[80]">
            <i class="ph-bold ph-x text-4xl"></i>
        </button>
        <div class="absolute inset-0 grid-bg opacity-40"></div>
        <a href="#how-it-works" onclick="toggleMobileMenu()" class="text-3xl font-bold text-heading hover:text-primary transition-colors z-10">How It Works</a>
        <a href="#pricing" onclick="toggleMobileMenu()" class="text-3xl font-bold text-heading hover:text-primary transition-colors z-10">Pricing</a>
        <a href="#samples" onclick="toggleMobileMenu()" class="text-3xl font-bold text-heading hover:text-primary transition-colors z-10">Sample Builds</a>
        <button onclick="toggleMobileMenu()" class="get-started-form bg-accent text-primary-dark px-10 py-4 rounded-xl font-extrabold text-xl z-10 active:scale-95 transition-transform">Start My Website</button>
    </div>
<!-- Sticky Bottom CTA (Mobile Only) -->
<div id="sticky-cta" class="fixed bottom-0 left-0 w-full z-40 p-4 md:hidden translate-y-full transition-transform duration-500 ease-in-out">
    <button class="get-started-form w-full bg-accent hover:bg-accent-hover text-primary-dark font-extrabold py-4 px-6 rounded-xl shadow-2xl shadow-accent/20 flex items-center justify-center gap-3 active:scale-95 transition-all">
        Start My Website Now <i class="ph-bold ph-rocket-launch text-xl"></i>
    </button>
</div>
<!-- Navigation -->
    <nav id="navbar" class="fixed top-0 w-full z-50 transition-all duration-300 py-6">
        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
              <a href="https://earthbreakdesigns.com"><div class="flex items-center gap-2">
              
                    <div class="w-10 h-10 bg-gradient-to-br from-primary to-primary-alt rounded-xl flex items-center justify-center text-primary-dark font-extrabold text-xl">EB</div>
                
                <span class="text-heading font-bold text-xl tracking-tight">Earthbreak<span class="text-primary">Designs</span></span>
            </div></a>
            <div class="hidden md:flex items-center gap-8">
                <a href="#how-it-works" class="text-[15px] font-medium hover:text-primary transition-colors">How It Works</a>
                <a href="#pricing" class="text-[15px] font-medium hover:text-primary transition-colors">Pricing</a>
                <a href="#" class="ds-open-popup-1 get-started-form bg-accent hover:bg-accent-hover text-primary-dark px-5 py-2 rounded-lg font-bold text-[15px] transition-all">Start My Website</a>
            </div>
            <button onclick="toggleMobileMenu()" class="md:hidden text-heading p-2 active:scale-90 transition-transform">
                <i class="ph-bold ph-list text-3xl"></i>
            </button>
        </div>
    </nav>


    <script>
        window.addEventListener('scroll', function() {
    const cta = document.getElementById('sticky-cta');
    // Calculate 2x the height of the screen
    const triggerHeight = window.innerHeight * 1.2; 

    if (window.scrollY > triggerHeight) {
        // Show the CTA
        cta.classList.remove('translate-y-full');
        cta.classList.add('translate-y-0');
    } else {
        // Hide it again if they scroll back to the top
        cta.classList.add('translate-y-full');
        cta.classList.remove('translate-y-0');
    }
});
    </script>