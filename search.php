<?php get_header(); ?>
<section class="py-16 max-w-6xl mx-auto px-6">
  <div class="inline-flex items-center gap-2 font-mono text-xs text-accent mb-3"><span class="w-5 h-px bg-accent"></span>Search</div>
  <h1 class="font-display font-bold text-3xl sm:text-4xl text-ink mb-2">Results for <span class="text-accent">"<?php echo esc_html(get_search_query()); ?>"</span></h1>
  <?php if (have_posts()) : global $wp_query; ?>
    <p class="font-mono text-xs text-inkfaint mb-10"><?php echo esc_html($wp_query->found_posts); ?> result(s)</p>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php while (have_posts()) : the_post(); ?>
        <article class="bg-surface border border-border rounded-2xl p-6 hover:shadow-card hover:-translate-y-1 transition-all">
          <div class="font-mono text-xs text-accent uppercase tracking-wide mb-2"><?php echo esc_html(ucfirst(get_post_type())); ?></div>
          <h2 class="font-display font-semibold text-base text-ink mb-2 leading-snug"><a href="<?php the_permalink(); ?>" class="hover:text-accent transition-colors"><?php the_title(); ?></a></h2>
          <p class="text-sm text-inkmuted leading-relaxed"><?php the_excerpt(); ?></p>
        </article>
      <?php endwhile; ?>
    </div>
  <?php else : ?>
    <p class="text-inkmuted mt-6">No results found. Try different keywords.</p>
  <?php endif; ?>
</section>
<?php get_footer(); ?>
