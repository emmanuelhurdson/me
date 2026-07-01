<?php get_header(); ?>
<article class="max-w-3xl mx-auto px-6 py-16">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <h1 class="font-display font-bold text-3xl sm:text-4xl text-ink mb-8"><?php the_title(); ?></h1>
    <?php if (has_post_thumbnail()) : ?><div class="rounded-2xl overflow-hidden border border-border mb-10"><?php the_post_thumbnail('large',['class'=>'w-full h-auto']); ?></div><?php endif; ?>
    <div class="post-content"><?php the_content(); ?></div>
  <?php endwhile; endif; ?>
</article>
<?php get_footer(); ?>
