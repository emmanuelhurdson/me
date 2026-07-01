<?php get_header(); ?>
<section class="min-h-[70vh] flex items-center justify-center py-24">
  <div class="text-center px-6">
    <div class="font-display font-bold text-[8rem] leading-none text-border mb-4">404</div>
    <div class="inline-flex items-center gap-2 font-mono text-xs text-accent mb-4"><span class="w-5 h-px bg-accent"></span>Page not found</div>
    <h1 class="font-display font-bold text-2xl text-ink mb-3">This path doesn't exist.</h1>
    <p class="text-inkmuted max-w-sm mx-auto mb-8">The page has been moved, deleted, or never existed. Check the URL or head back home.</p>
    <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-flex items-center gap-2 bg-ink text-bg text-sm font-medium px-5 py-3 rounded-xl hover:bg-accent transition-colors">← Back home</a>
  </div>
</section>
<?php get_footer(); ?>
