<?php
/**
 * Hero section.
 */
?>
<section id="hero" class="relative overflow-hidden ds-grid-bg">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-12 pb-16 md:pt-16 md:pb-20">
        <div class="grid lg:grid-cols-[1.15fr_0.85fr] gap-8 lg:gap-12 items-center">
            <div class="ds-reveal">
                <div class="inline-flex items-center gap-2 font-mono text-xs text-accent bg-accent-light px-3 py-1.5 rounded-full mb-6">
                    <span class="ds-pulse"></span>
                    <?php echo esc_html( ds_portfolio_option( 'hero_eyebrow' ) ); ?>
                </div>

                <h1 class="font-display font-bold text-[2.35rem] sm:text-5xl lg:text-[3.25rem] leading-[1.08] text-ink mb-4">
                    <?php echo esc_html( ds_get( 'ds_full_name', 'Alex Morgan' ) ); ?>
                </h1>

                <div class="font-mono text-base sm:text-lg text-inkmuted mb-5 h-8">
                    <span class="text-accent">&gt;</span> <span id="typed-role"></span><span class="ds-cursor"></span>
                </div>

                <p class="text-base sm:text-lg text-inkmuted leading-relaxed max-w-xl mb-7">
                    <?php echo esc_html( ds_get( 'ds_short_bio', 'I build systems that scale, dashboards that clarify, and websites that are easy to manage.' ) ); ?>
                </p>

                <div class="flex flex-wrap items-center gap-3 mb-8">
                    <a href="#projects" class="inline-flex items-center gap-2 bg-ink text-bg text-sm font-medium px-5 py-3 rounded-xl hover:bg-accent transition-colors shadow-soft">
                        <?php echo esc_html( ds_portfolio_option( 'hero_primary_cta' ) ); ?> <?php echo ds_icon( 'arrow-right', 'w-4 h-4' ); ?>
                    </a>
                    <?php $resume = ds_get( 'ds_resume_url' ); ?>
                    <?php if ( $resume && $resume !== '#' ) : ?>
                        <a href="<?php echo esc_url( $resume ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-surface border border-border text-ink text-sm font-medium px-5 py-3 rounded-xl hover:border-ink transition-colors">
                            <?php echo ds_icon( 'download', 'w-4 h-4' ); ?> <?php esc_html_e( 'Download CV', 'devstack' ); ?>
                        </a>
                    <?php endif; ?>
                    <a href="#contact" class="inline-flex items-center gap-2 text-sm font-medium text-inkmuted hover:text-ink px-2 py-3 transition-colors">
                        <?php echo ds_icon( 'send', 'w-4 h-4' ); ?> <?php echo esc_html( ds_portfolio_option( 'hero_contact_cta' ) ); ?>
                    </a>
                </div>

                <div class="flex flex-wrap gap-x-10 gap-y-4">
                    <?php
                    $stats = [
                        [ ds_get( 'ds_stat1_num', '3+' ), ds_get( 'ds_stat1_label', 'Years Experience' ) ],
                        [ ds_get( 'ds_stat2_num', '18+' ), ds_get( 'ds_stat2_label', 'Projects Shipped' ) ],
                        [ ds_get( 'ds_stat3_num', '99.9%' ), ds_get( 'ds_stat3_label', 'Avg. Uptime' ) ],
                    ];
                    foreach ( $stats as $stat ) :
                        ?>
                        <div>
                            <div class="font-display font-bold text-3xl text-ink leading-none"><?php echo esc_html( $stat[0] ); ?></div>
                            <div class="font-mono text-xs text-inkfaint mt-1.5 uppercase tracking-wide"><?php echo esc_html( $stat[1] ); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="ds-reveal" style="transition-delay:.1s">
                <div class="bg-[#0d1117] border border-border rounded-2xl shadow-card overflow-hidden">
                    <div class="flex items-center justify-between px-5 py-3.5 border-b border-white/10 bg-white/5">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-[#ff5f57]"></span>
                            <span class="w-3 h-3 rounded-full bg-[#ffbd2e]"></span>
                            <span class="w-3 h-3 rounded-full bg-[#28c840]"></span>
                        </div>
                        <span class="font-mono text-[10px] text-white/50">portfolio.ts</span>
                    </div>
                    <div class="p-5 font-mono text-sm leading-7">
                        <div><span class="text-[#ff7b72]">const</span> <span class="text-[#79c0ff]">developer</span> <span class="text-white/60">=</span> <span class="text-[#a5d6ff]">"<?php echo esc_html( ds_get( 'ds_full_name', 'Alex Morgan' ) ); ?>"</span>;</div>
                        <div><span class="text-[#ff7b72]">const</span> <span class="text-[#79c0ff]">experience</span> <span class="text-white/60">=</span> <span class="text-[#a5d6ff]">"3+ years"</span>;</div>
                        <div><span class="text-[#ff7b72]">const</span> <span class="text-[#79c0ff]">projects</span> <span class="text-white/60">=</span> <span class="text-[#a5d6ff]">"18+ shipped"</span>;</div>
                        <br>
                        <div><span class="text-[#d2a8ff]">build</span><span class="text-white/60">(</span>{</div>
                        <div class="pl-5"><span class="text-[#7ee787]">skills</span>: [<span class="text-[#a5d6ff]">"WordPress"</span>, <span class="text-[#a5d6ff]">"PHP"</span>, <span class="text-[#a5d6ff]">"JavaScript"</span>],</div>
                        <div class="pl-5"><span class="text-[#7ee787]">focus</span>: <span class="text-[#a5d6ff]">"clean, editable systems"</span>,</div>
                        <div class="pl-5"><span class="text-[#7ee787]">status</span>: <span class="text-[#a5d6ff]">"ready"</span></div>
                        <div>});<span class="ds-cursor"></span></div>
                    </div>
                    <div class="px-5 py-3 bg-white/5 border-t border-white/10 font-mono text-[11px] text-white/40">
                        npm run ship --portfolio
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
