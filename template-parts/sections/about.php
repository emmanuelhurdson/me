<?php
/**
 * About section.
 */
$about_cards = ds_get_about_cards();
$about_tones = [
    'accent' => [ 'border' => 'hover:border-accent', 'bg' => 'bg-accent-light', 'text' => 'text-accent' ],
    'amber'  => [ 'border' => 'hover:border-amber', 'bg' => 'bg-amber-light', 'text' => 'text-amber' ],
    'green'  => [ 'border' => 'hover:border-green', 'bg' => 'bg-green-light', 'text' => 'text-green' ],
    'ink'    => [ 'border' => 'hover:border-ink', 'bg' => 'bg-surface2', 'text' => 'text-ink' ],
];
?>
<section id="about" class="py-14 sm:py-16 lg:py-20 border-t border-border bg-bg">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid lg:grid-cols-[0.85fr_1.15fr] gap-8 lg:gap-12 items-start">
            <div class="ds-reveal">
                <div class="relative aspect-[4/5] rounded-2xl overflow-hidden bg-surface2 border border-border">
                    <?php if ( has_post_thumbnail( get_option( 'page_on_front' ) ) ) : ?>
                        <?php the_post_thumbnail( 'large', [ 'class' => 'w-full h-full object-cover', 'alt' => esc_attr( ds_get( 'ds_full_name' ) ) ] ); ?>
                    <?php else : ?>
                        <div class="absolute inset-0 flex flex-col items-center justify-center gap-3 text-inkfaint">
                            <?php echo ds_icon( 'user', 'w-14 h-14 opacity-40' ); ?>
                            <span class="font-mono text-xs">Add a photo via Customizer</span>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="mt-4 flex items-center gap-3 bg-surface border border-border rounded-xl px-4 py-3 shadow-soft">
                    <span class="ds-pulse"></span>
                    <div>
                        <div class="font-mono text-[10px] text-inkfaint uppercase tracking-wide"><?php echo esc_html( ds_portfolio_option( 'about_status_label' ) ); ?></div>
                        <div class="font-display font-semibold text-sm text-ink"><?php echo esc_html( ds_portfolio_option( 'about_status_value' ) ); ?></div>
                    </div>
                </div>
            </div>

            <div class="ds-reveal" style="transition-delay:.08s">
                <div class="inline-flex items-center gap-2 font-mono text-xs text-accent mb-4">
                    <span class="w-5 h-px bg-accent"></span> <?php echo esc_html( ds_portfolio_option( 'about_eyebrow' ) ); ?>
                </div>
                <h2 class="font-display font-bold text-3xl sm:text-4xl text-ink mb-5 leading-tight"><?php echo nl2br( esc_html( ds_portfolio_option( 'about_title' ) ) ); ?></h2>

                <div class="space-y-3 text-inkmuted leading-relaxed mb-8">
                    <?php echo ds_portfolio_rich_text( 'about_body' ); ?>
                </div>

                <div class="grid sm:grid-cols-3 gap-4">
                    <?php foreach ( $about_cards as $card ) :
                        $tone = $about_tones[ $card['color'] ] ?? $about_tones['accent'];
                    ?>
                        <div class="bg-surface border border-border rounded-xl p-5 <?php echo esc_attr( $tone['border'] ); ?> transition-colors">
                            <div class="w-9 h-9 rounded-lg <?php echo esc_attr( $tone['bg'] . ' ' . $tone['text'] ); ?> flex items-center justify-center mb-3"><?php echo ds_icon( $card['icon'], 'w-4.5 h-4.5' ); ?></div>
                            <div class="font-display font-semibold text-sm text-ink mb-1.5"><?php echo esc_html( $card['title'] ); ?></div>
                            <p class="text-xs text-inkfaint leading-relaxed"><?php echo esc_html( $card['desc'] ); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
