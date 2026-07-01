<?php get_header(); ?>
<article class="max-w-3xl mx-auto px-6 py-16">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
  <div class="mb-8">
    <?php $cats = get_the_category(); if ($cats) : ?>
      <span class="inline-flex font-mono text-xs text-accent bg-accent-light px-3 py-1 rounded-full mb-4"><?php echo esc_html($cats[0]->name); ?></span>
    <?php endif; ?>
    <h1 class="font-display font-bold text-3xl sm:text-4xl text-ink leading-tight mb-4"><?php the_title(); ?></h1>
    <div class="flex flex-wrap gap-5 font-mono text-xs text-inkfaint">
      <span class="flex items-center gap-1.5"><?php echo ds_icon('calendar','w-3.5 h-3.5'); ?> <?php echo get_the_date('M j, Y'); ?></span>
      <span class="flex items-center gap-1.5"><?php echo ds_icon('clock','w-3.5 h-3.5'); ?> <?php echo ds_reading_time(); ?></span>
      <span class="flex items-center gap-1.5"><?php echo ds_icon('user','w-3.5 h-3.5'); ?> <?php the_author(); ?></span>
    </div>
  </div>
  <?php if (has_post_thumbnail()) : ?>
    <div class="rounded-2xl overflow-hidden border border-border mb-10"><?php the_post_thumbnail('large', ['class' => 'w-full h-auto']); ?></div>
  <?php endif; ?>
  <div class="post-content"><?php the_content(); ?></div>
  <div class="mt-10 pt-6 border-t border-border">
    <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="inline-flex items-center gap-2 text-sm font-medium text-ink border border-border px-4 py-2.5 rounded-xl hover:border-ink transition-colors">
      ← All articles
    </a>
  </div>
  <?php endwhile; endif; ?>
</article>
<?php get_footer(); ?>
