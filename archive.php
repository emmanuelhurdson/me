<?php get_header(); ?>
<section class="py-16 max-w-6xl mx-auto px-6">
  <div class="inline-flex items-center gap-2 font-mono text-xs text-accent mb-3"><span class="w-5 h-px bg-accent"></span><?php post_type_archive_title('',true); ?></div>
  <h1 class="font-display font-bold text-4xl text-ink mb-10"><?php the_archive_title(); ?></h1>
  <?php if (have_posts()) : ?>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php while (have_posts()) : the_post(); ?>
        <article class="bg-surface border border-border rounded-2xl overflow-hidden hover:shadow-card hover:-translate-y-1 transition-all">
          <?php if (has_post_thumbnail()) : ?><div class="aspect-[16/9] overflow-hidden"><?php the_post_thumbnail('blog-thumb',['class'=>'w-full h-full object-cover']); ?></div><?php endif; ?>
          <div class="p-6">
            <div class="font-mono text-xs text-accent uppercase tracking-wide mb-2"><?php $c=get_the_category(); echo $c ? esc_html($c[0]->name) : get_post_type(); ?></div>
            <h2 class="font-display font-semibold text-base text-ink mb-2 leading-snug"><a href="<?php the_permalink(); ?>" class="hover:text-accent transition-colors"><?php the_title(); ?></a></h2>
            <p class="text-sm text-inkmuted leading-relaxed mb-4"><?php the_excerpt(); ?></p>
            <div class="flex gap-4 font-mono text-[11px] text-inkfaint">
              <span class="flex items-center gap-1"><?php echo ds_icon('calendar','w-3 h-3'); ?> <?php echo get_the_date('M j, Y'); ?></span>
              <span class="flex items-center gap-1"><?php echo ds_icon('clock','w-3 h-3'); ?> <?php echo ds_reading_time(); ?></span>
            </div>
          </div>
        </article>
      <?php endwhile; ?>
    </div>
    <div class="mt-12 flex justify-center"><?php the_posts_pagination(['mid_size'=>2]); ?></div>
  <?php else : ?>
    <p class="text-inkmuted">No posts found.</p>
  <?php endif; ?>
</section>
<?php get_footer(); ?>
