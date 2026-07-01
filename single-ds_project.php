<?php get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post();
  $pid    = get_the_ID();
  $github = get_post_meta($pid,'ds_github_url',true);
  $live   = get_post_meta($pid,'ds_live_url',true);
  $year   = get_post_meta($pid,'ds_year',true);
  $role   = get_post_meta($pid,'ds_role',true);
  $impact = get_post_meta($pid,'ds_impact',true);
  $cats   = get_the_terms($pid,'project_category');
  $cat    = $cats ? $cats[0] : null;
?>
<article class="max-w-4xl mx-auto px-6 py-16">
  <div class="mb-8">
    <?php if ($cat) : $color = ds_category_color($cat->slug); ?>
      <span class="inline-flex font-mono text-xs text-<?php echo esc_attr($color); ?> bg-<?php echo esc_attr($color); ?>-light px-3 py-1 rounded-full mb-4"><?php echo esc_html($cat->name); ?></span>
    <?php endif; ?>
    <h1 class="font-display font-bold text-3xl sm:text-4xl text-ink leading-tight mb-4"><?php the_title(); ?></h1>
    <div class="flex flex-wrap gap-4 mb-5 font-mono text-xs text-inkfaint">
      <?php if ($year) : ?><span>📅 <?php echo esc_html($year); ?></span><?php endif; ?>
      <?php if ($role) : ?><span>👤 <?php echo esc_html($role); ?></span><?php endif; ?>
      <?php if ($impact) : ?><span class="text-green font-medium"><?php echo esc_html($impact); ?></span><?php endif; ?>
    </div>
    <div class="flex gap-3 flex-wrap">
      <?php if ($github) : ?><a href="<?php echo esc_url($github); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-surface border border-border text-sm font-medium px-4 py-2.5 rounded-xl hover:border-ink transition-colors"><?php echo ds_icon('github','w-4 h-4'); ?> View Code</a><?php endif; ?>
      <?php if ($live) : ?><a href="<?php echo esc_url($live); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-ink text-bg text-sm font-medium px-4 py-2.5 rounded-xl hover:bg-accent transition-colors"><?php echo ds_icon('external','w-4 h-4'); ?> Live Demo</a><?php endif; ?>
    </div>
  </div>
  <?php if (has_post_thumbnail()) : ?>
    <div class="rounded-2xl overflow-hidden border border-border mb-10"><?php the_post_thumbnail('large', ['class' => 'w-full h-auto']); ?></div>
  <?php endif; ?>
  <div class="mb-8"><?php echo ds_project_tech_pills($pid); ?></div>
  <div class="post-content"><?php the_content(); ?></div>
  <div class="mt-10 pt-6 border-t border-border">
    <a href="<?php echo esc_url(get_post_type_archive_link('ds_project')); ?>" class="inline-flex items-center gap-2 text-sm font-medium text-ink border border-border px-4 py-2.5 rounded-xl hover:border-ink transition-colors">← All projects</a>
  </div>
</article>
<?php endwhile; endif; get_footer(); ?>
