<?php
$categories    = ds_get_skill_categories();
$proficiencies = ds_get_skill_proficiencies();
?>
<section id="skills" class="py-24 bg-surface2/60 border-t border-border">
    <div class="max-w-6xl mx-auto px-6">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-14 ds-reveal">
            <div>
                <div class="inline-flex items-center gap-2 font-mono text-xs text-accent mb-4">
                    <span class="w-5 h-px bg-accent"></span> Technical skills
                </div>
                <h2 class="font-display font-bold text-3xl sm:text-4xl text-ink">The full stack.</h2>
            </div>
            <p class="text-inkmuted max-w-sm">Tools and technologies you can update manually from the WordPress dashboard.</p>
        </div>

        <div class="grid lg:grid-cols-[1.2fr_1fr] gap-14">
            <div class="space-y-8 ds-reveal">
                <?php foreach ( $categories as $cat ) : ?>
                    <div>
                        <div class="font-mono text-xs uppercase tracking-wider text-inkfaint mb-3"><?php echo esc_html( $cat['label'] ); ?></div>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ( $cat['items'] as $item ) : ?>
                                <span class="inline-flex items-center gap-1.5 font-mono text-xs text-inkmuted bg-surface border border-border px-3 py-1.5 rounded-full hover:text-ink transition-colors">
                                    <span class="w-1.5 h-1.5 rounded-full bg-<?php echo esc_attr( $cat['color'] ); ?>"></span>
                                    <?php echo esc_html( $item ); ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="ds-reveal" style="transition-delay:.08s">
                <div class="font-mono text-xs uppercase tracking-wider text-inkfaint mb-5">Proficiency overview</div>
                <div class="space-y-5">
                    <?php foreach ( $proficiencies as $skill ) : ?>
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-medium text-ink"><?php echo esc_html( $skill['name'] ); ?></span>
                                <span class="font-mono text-xs text-inkfaint"><?php echo esc_html( $skill['pct'] ); ?>%</span>
                            </div>
                            <div class="h-1.5 bg-surface rounded-full overflow-hidden border border-border">
                                <div class="ds-bar-fill h-full bg-<?php echo esc_attr( $skill['color'] ); ?> rounded-full" data-width="<?php echo esc_attr( $skill['pct'] ); ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
