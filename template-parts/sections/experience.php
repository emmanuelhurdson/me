<?php $experiences = ds_get_work_history(); ?>
<section id="experience" class="py-24 border-t border-border">
    <div class="max-w-6xl mx-auto px-6">
        <div class="inline-flex items-center gap-2 font-mono text-xs text-accent mb-4 ds-reveal">
            <span class="w-5 h-px bg-accent"></span> Work history
        </div>
        <h2 class="font-display font-bold text-3xl sm:text-4xl text-ink mb-12 ds-reveal">Where I've built.</h2>

        <div class="grid md:grid-cols-[220px_1fr] gap-10 ds-reveal">
            <ul class="flex md:flex-col overflow-x-auto md:overflow-visible gap-1 border-b md:border-b-0 md:border-l border-border" role="tablist">
                <?php foreach ( $experiences as $index => $exp ) : ?>
                    <?php $active = $index === 0; ?>
                    <li class="exp-tab flex-shrink-0 cursor-pointer font-mono text-sm px-4 py-3 border-b-2 md:border-b-0 md:border-l-2 -ml-px transition-colors <?php echo $active ? 'text-accent border-accent bg-accent-light/50' : 'text-inkfaint border-transparent hover:text-ink'; ?>" data-tab="<?php echo esc_attr( $exp['id'] ); ?>" role="tab" aria-selected="<?php echo $active ? 'true' : 'false'; ?>" tabindex="<?php echo $active ? '0' : '-1'; ?>">
                        <?php echo esc_html( $exp['short'] ); ?>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div>
                <?php foreach ( $experiences as $index => $exp ) : ?>
                    <?php $active = $index === 0; ?>
                    <div class="exp-panel <?php echo $active ? '' : 'hidden'; ?>" id="panel-<?php echo esc_attr( $exp['id'] ); ?>" role="tabpanel">
                        <div class="mb-6">
                            <div class="font-display font-semibold text-xl text-ink"><?php echo esc_html( $exp['role'] ); ?></div>
                            <div class="text-accent text-sm font-medium mt-1"><?php echo esc_html( $exp['company'] ); ?></div>
                            <div class="font-mono text-xs text-inkfaint mt-1"><?php echo esc_html( $exp['period'] ); ?></div>
                        </div>
                        <ul class="space-y-3">
                            <?php foreach ( $exp['points'] as $point ) : ?>
                                <li class="flex gap-3 text-sm text-inkmuted leading-relaxed">
                                    <span class="text-accent mt-1 flex-shrink-0"><?php echo ds_icon( 'arrow-right', 'w-3.5 h-3.5' ); ?></span>
                                    <?php echo esc_html( $point ); ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
