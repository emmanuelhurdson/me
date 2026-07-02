<?php
$manual_posts   = array_slice( ds_get_manual_writing(), 0, 3 );
$writing_archive_url = ds_writing_archive_url();
?>
<section id="blog" class="py-14 sm:py-16 lg:py-20 bg-surface2 border-t border-border">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-8 sm:mb-10 ds-reveal">
            <div>
                <div class="inline-flex items-center gap-2 font-mono text-xs text-accent mb-4">
                    <span class="w-5 h-px bg-accent"></span> <?php echo esc_html( ds_portfolio_option( 'writing_eyebrow' ) ); ?>
                </div>
                <h2 class="font-display font-bold text-3xl sm:text-4xl text-ink"><?php echo esc_html( ds_portfolio_option( 'writing_title' ) ); ?></h2>
            </div>
            <?php if ( $writing_archive_url ) : ?>
                <a href="<?php echo esc_url( $writing_archive_url ); ?>" class="inline-flex items-center gap-2 text-sm font-medium text-ink border border-border px-4 py-2.5 rounded-xl hover:border-ink transition-colors">
                    <?php echo esc_html( ds_portfolio_option( 'writing_archive_label' ) ); ?> <?php echo ds_icon( 'arrow-right', 'w-3.5 h-3.5' ); ?>
                </a>
            <?php endif; ?>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
            <?php foreach ( $manual_posts as $index => $post_item ) : ?>
                <article class="ds-reveal <?php echo $index > 0 ? 'hidden sm:block' : ''; ?> bg-surface border border-border rounded-2xl overflow-hidden hover:shadow-card hover:-translate-y-1 transition-all">
                    <div class="aspect-[16/9] bg-surface2 overflow-hidden">
                        <?php if ( $post_item['image'] ) : ?>
                            <img src="<?php echo esc_url( $post_item['image'] ); ?>" alt="<?php echo esc_attr( $post_item['title'] ); ?>" class="w-full h-full object-cover">
                        <?php else : ?>
                            <div class="w-full h-full flex items-center justify-center font-mono text-xs text-inkfaint">Add image URL in dashboard</div>
                        <?php endif; ?>
                    </div>
                    <div class="p-6">
                        <div class="font-mono text-xs text-accent uppercase tracking-wide mb-2"><?php echo esc_html( $post_item['category'] ); ?></div>
                        <h3 class="font-display font-semibold text-base text-ink mb-2 leading-snug">
                            <?php if ( $post_item['url'] && $post_item['url'] !== '#' ) : ?>
                                <a href="<?php echo esc_url( $post_item['url'] ); ?>" class="hover:text-accent transition-colors"><?php echo esc_html( $post_item['title'] ); ?></a>
                            <?php else : ?>
                                <?php echo esc_html( $post_item['title'] ); ?>
                            <?php endif; ?>
                        </h3>
                        <p class="text-sm text-inkmuted leading-relaxed mb-4"><?php echo esc_html( $post_item['excerpt'] ); ?></p>
                        <div class="flex gap-4 font-mono text-[11px] text-inkfaint">
                            <span class="flex items-center gap-1"><?php echo ds_icon( 'calendar', 'w-3 h-3' ); ?> <?php echo esc_html( $post_item['date'] ); ?></span>
                            <span class="flex items-center gap-1"><?php echo ds_icon( 'clock', 'w-3 h-3' ); ?> <?php echo esc_html( $post_item['read'] ); ?></span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
