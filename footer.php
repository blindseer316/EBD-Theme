<!-- FOOTER -->
<div class="border-t border-border py-10 px-7">
  <div class="max-w-6xl mx-auto flex items-center justify-between flex-wrap gap-4">
    <span class="text-muted font-extrabold">Earthbreak<span class="text-primary">Designs</span></span>
    <span class="text-[14px] text-muted">© <?php echo date('Y'); ?> Earthbreak Designs</span>
  </div>
</div>

<script>

    // Mobile Menu logic
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobileMenu');
            const isHidden = mobileMenu.classList.contains('pointer-events-none');
            
            if (isHidden) {
                // Opening
                mobileMenu.classList.remove('opacity-0', 'pointer-events-none');
                mobileMenu.classList.add('opacity-100');
                document.body.style.overflow = 'hidden';
            } else {
                // Closing
                mobileMenu.classList.add('opacity-0', 'pointer-events-none');
                mobileMenu.classList.remove('opacity-100');
                document.body.style.overflow = 'auto';
            }
        }
</script>

    <?php wp_footer(); ?>
</body>
</html>