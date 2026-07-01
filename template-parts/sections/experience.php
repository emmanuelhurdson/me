<?php $experiences = ds_get_work_history(); ?>
<section id="experience" class="py-14 sm:py-16 lg:py-20 border-t border-border bg-bg">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="inline-flex items-center gap-2 font-mono text-xs text-accent mb-4 ds-reveal">
            <span class="w-5 h-px bg-accent"></span> <?php echo esc_html( ds_portfolio_option( 'experience_eyebrow' ) ); ?>
        </div>
        <h2 class="font-display font-bold text-3xl sm:text-4xl text-ink mb-8 sm:mb-10 ds-reveal"><?php echo esc_html( ds_portfolio_option( 'experience_title' ) ); ?></h2>

        <div class="grid md:grid-cols-[220px_1fr] gap-6 md:gap-10 ds-reveal">
            <ul class="ds-side-stack flex md:flex-col overflow-x-auto md:overflow-visible gap-1 border-b md:border-b-0 md:border-l border-border snap-x" role="tablist">
                <?php foreach ( $experiences as $index => $exp ) : ?>
                    <?php $active = $index === 0; ?>
                    <li class="exp-tab flex-shrink-0 cursor-pointer font-mono text-sm px-4 py-3 border-b-2 md:border-b-0 md:border-l-2 -ml-px transition-colors <?php echo $active ? 'is-active text-accent border-accent bg-accent-light' : 'text-inkfaint border-transparent hover:text-ink'; ?>" data-tab="<?php echo esc_attr( $exp['id'] ); ?>" role="tab" aria-selected="<?php echo $active ? 'true' : 'false'; ?>" tabindex="<?php echo $active ? '0' : '-1'; ?>">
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
