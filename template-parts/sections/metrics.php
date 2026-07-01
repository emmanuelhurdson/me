<section id="metrics" class="py-24 bg-ink text-bg">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center max-w-xl mx-auto mb-16 ds-reveal">
            <div class="inline-flex items-center gap-2 font-mono text-xs text-accent mb-4 justify-center">
                <span class="w-5 h-px bg-accent"></span> Impact in numbers
            </div>
            <h2 class="font-display font-bold text-3xl sm:text-4xl mb-4">Data tells the story.</h2>
            <p class="text-white/50">Real numbers from real projects and real delivery habits.</p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-14 ds-reveal">
            <?php
            $metrics = [
                [ 'num' => '3', 'suffix' => '+', 'label' => 'Years Experience' ],
                [ 'num' => '18', 'suffix' => '+', 'label' => 'Projects Shipped' ],
                [ 'num' => '99.9', 'suffix' => '%', 'label' => 'Care For Uptime' ],
                [ 'num' => '100', 'suffix' => '%', 'label' => 'Dashboard Editable' ],
            ];
            foreach ( $metrics as $metric ) :
                ?>
                <div class="bg-white/5 border border-white/10 rounded-2xl p-6 text-center hover:bg-white/10 transition-colors">
                    <div class="font-display font-bold text-3xl sm:text-4xl text-white"><?php echo esc_html( $metric['num'] ); ?><span class="text-accent"><?php echo esc_html( $metric['suffix'] ); ?></span></div>
                    <div class="font-mono text-[11px] text-white/40 uppercase tracking-wide mt-2"><?php echo esc_html( $metric['label'] ); ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="bg-white/5 border border-white/10 rounded-2xl p-7 ds-reveal">
            <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
                <div class="font-display font-semibold text-sm text-white">Projects delivered - last 8 quarters</div>
                <div class="flex gap-5 font-mono text-[11px] text-white/40">
                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-accent"></span>Software</span>
                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-amber"></span>Data / Infra</span>
                </div>
            </div>
            <div class="flex items-end gap-2 h-28" role="img" aria-label="Bar chart showing project delivery over 8 quarters">
                <?php
                $quarters = [ [ 45, 30 ], [ 52, 42 ], [ 60, 48 ], [ 58, 62 ], [ 72, 64 ], [ 85, 70 ], [ 78, 88 ], [ 100, 82 ] ];
                foreach ( $quarters as $quarter ) :
                    ?>
                    <div class="flex-1 flex items-end gap-1 h-full">
                        <div class="ds-chart-bar flex-1 bg-accent rounded-t" style="height:<?php echo esc_attr( $quarter[0] ); ?>%"></div>
                        <div class="ds-chart-bar flex-1 bg-amber rounded-t" style="height:<?php echo esc_attr( $quarter[1] ); ?>%"></div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="flex gap-2 mt-3">
                <?php foreach ( [ 'Q1', 'Q2', 'Q3', 'Q4', 'Q1', 'Q2', 'Q3', 'Q4' ] as $quarter ) : ?>
                    <div class="flex-1 text-center font-mono text-[10px] text-white/30"><?php echo esc_html( $quarter ); ?></div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
