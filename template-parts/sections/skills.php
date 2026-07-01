<?php
$categories    = ds_get_skill_categories();
$color_map      = [
    'accent' => '#2563EB',
    'amber'  => '#D97706',
    'green'  => '#059669',
    'ink'    => '#1A2238',
];
?>
<section id="skills" class="py-14 sm:py-16 lg:py-20 bg-surface2 border-t border-border">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8 sm:mb-10 ds-reveal">
            <div>
                <div class="inline-flex items-center gap-2 font-mono text-xs text-accent mb-4">
                    <span class="w-5 h-px bg-accent"></span> <?php echo esc_html( ds_portfolio_option( 'skills_eyebrow' ) ); ?>
                </div>
                <h2 class="font-display font-bold text-3xl sm:text-4xl text-ink leading-tight"><?php echo esc_html( ds_portfolio_option( 'skills_title' ) ); ?></h2>
            </div>
            <p class="text-sm sm:text-base text-inkmuted max-w-sm"><?php echo esc_html( ds_portfolio_option( 'skills_intro' ) ); ?></p>
        </div>

        <div class="grid sm:grid-cols-2 gap-4 sm:gap-5">
            <?php foreach ( $categories as $cat ) : ?>
                <div class="bg-surface border border-border rounded-xl p-4 sm:p-5 shadow-soft ds-reveal">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <div class="font-mono text-xs uppercase tracking-wider text-inkfaint"><?php echo esc_html( $cat['label'] ); ?></div>
                        <div class="font-mono text-[11px] text-inkfaint"><?php echo esc_html( count( $cat['items'] ) ); ?> tools</div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach ( $cat['items'] as $item ) : ?>
                            <span class="inline-flex items-center gap-1.5 font-mono text-xs text-inkmuted bg-surface border border-border px-3 py-1.5 rounded-full hover:text-ink transition-colors">
                                <span class="w-1.5 h-1.5 rounded-full" style="background-color: <?php echo esc_attr( $color_map[ $cat['color'] ] ?? $color_map['accent'] ); ?>"></span>
                                <?php echo esc_html( $item ); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
