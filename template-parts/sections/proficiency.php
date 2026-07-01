<?php
$categories    = ds_get_skill_categories();
$proficiencies = ds_get_skill_proficiencies();
$color_map      = [
    'accent' => '#2563EB',
    'amber'  => '#D97706',
    'green'  => '#059669',
    'ink'    => '#1A2238',
];
$total_tools = 0;
foreach ( $categories as $cat ) {
    $total_tools += count( $cat['items'] );
}
$scores      = array_column( $proficiencies, 'pct' );
$avg_score   = $scores ? round( array_sum( $scores ) / count( $scores ) ) : 0;
$top_score   = $scores ? max( $scores ) : 0;
$top_skill   = '';
foreach ( $proficiencies as $skill ) {
    if ( (int) $skill['pct'] === (int) $top_score ) {
        $top_skill = $skill['name'];
        break;
    }
}
?>
<section id="proficiency" class="py-14 sm:py-16 lg:py-20 border-t border-border bg-bg">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 mb-8 sm:mb-10 ds-reveal">
            <div>
                <div class="inline-flex items-center gap-2 font-mono text-xs text-accent mb-4">
                    <span class="w-5 h-px bg-accent"></span> <?php echo esc_html( ds_portfolio_option( 'proficiency_eyebrow' ) ); ?>
                </div>
                <h2 class="font-display font-bold text-3xl sm:text-4xl text-ink leading-tight"><?php echo esc_html( ds_portfolio_option( 'proficiency_title' ) ); ?></h2>
            </div>
            <p class="text-sm sm:text-base text-inkmuted max-w-md"><?php echo esc_html( ds_portfolio_option( 'proficiency_intro' ) ); ?></p>
        </div>

        <div class="ds-skill-dashboard border border-border rounded-xl p-4 sm:p-5 lg:p-6 shadow-card overflow-hidden ds-reveal">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
                <div class="ds-dashboard-stat bg-surface border border-border rounded-lg p-4">
                    <strong class="block font-display text-3xl text-ink leading-none"><?php echo esc_html( $avg_score ); ?><span class="text-accent">%</span></strong>
                    <span class="font-mono text-[10px] uppercase tracking-wide text-inkfaint">Avg readiness</span>
                </div>
                <div class="ds-dashboard-stat bg-surface border border-border rounded-lg p-4">
                    <strong class="block font-display text-3xl text-ink leading-none"><?php echo esc_html( count( $proficiencies ) ); ?></strong>
                    <span class="font-mono text-[10px] uppercase tracking-wide text-inkfaint">Focus areas</span>
                </div>
                <div class="ds-dashboard-stat bg-surface border border-border rounded-lg p-4">
                    <strong class="block font-display text-3xl text-ink leading-none"><?php echo esc_html( $top_score ); ?><span class="text-green">%</span></strong>
                    <span class="font-mono text-[10px] uppercase tracking-wide text-inkfaint"><?php echo esc_html( $top_skill ?: 'Top score' ); ?></span>
                </div>
                <div class="ds-dashboard-stat bg-surface border border-border rounded-lg p-4">
                    <strong class="block font-display text-3xl text-ink leading-none"><?php echo esc_html( $total_tools ); ?><span class="text-amber">+</span></strong>
                    <span class="font-mono text-[10px] uppercase tracking-wide text-inkfaint">Tools tracked</span>
                </div>
            </div>

            <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-4">
                <?php foreach ( $proficiencies as $skill ) :
                    $meter_color = $color_map[ $skill['color'] ] ?? $color_map['accent'];
                    $impact_label = $skill['pct'] >= 88 ? 'High delivery impact' : ( $skill['pct'] >= 84 ? 'Strong production use' : 'Active growth area' );
                ?>
                    <div class="ds-skill-card bg-surface border border-border rounded-lg p-3 sm:p-4">
                        <div class="flex items-center gap-3">
                            <div class="ds-skill-meter relative w-14 h-14 flex-shrink-0 rounded-full" style="--meter-value: <?php echo esc_attr( $skill['pct'] ); ?>%; --meter-color: <?php echo esc_attr( $meter_color ); ?>;">
                                <span class="absolute inset-0 z-10 flex items-center justify-center font-mono text-[11px] font-semibold text-ink"><?php echo esc_html( $skill['pct'] ); ?>%</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-3">
                                    <strong class="block font-display text-base text-ink leading-snug truncate"><?php echo esc_html( $skill['name'] ); ?></strong>
                                    <span class="hidden sm:inline-flex font-mono text-[10px] text-inkfaint"><?php echo esc_html( $skill['pct'] ); ?>/100</span>
                                </div>
                                <div class="mt-2 h-1.5 bg-surface2 rounded-full overflow-hidden border border-border">
                                    <div class="ds-bar-fill h-full rounded-full" style="background-color: <?php echo esc_attr( $meter_color ); ?>" data-width="<?php echo esc_attr( $skill['pct'] ); ?>%"></div>
                                </div>
                                <div class="mt-2 font-mono text-[10px] uppercase tracking-wide text-inkfaint"><?php echo esc_html( $impact_label ); ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
