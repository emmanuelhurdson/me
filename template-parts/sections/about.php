<?php
/**
 * About section.
 */
?>
<section id="about" class="py-24 border-t border-border">
    <div class="max-w-6xl mx-auto px-6">
        <div class="grid lg:grid-cols-[0.85fr_1.15fr] gap-16 items-start">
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
                        <div class="font-mono text-[10px] text-inkfaint uppercase tracking-wide">Currently</div>
                        <div class="font-display font-semibold text-sm text-ink">Open to work</div>
                    </div>
                </div>
            </div>

            <div class="ds-reveal" style="transition-delay:.08s">
                <div class="inline-flex items-center gap-2 font-mono text-xs text-accent mb-4">
                    <span class="w-5 h-px bg-accent"></span> About me
                </div>
                <h2 class="font-display font-bold text-3xl sm:text-4xl text-ink mb-6 leading-tight">Engineer, analyst,<br>infrastructure builder.</h2>

                <div class="space-y-4 text-inkmuted leading-relaxed mb-10">
                    <?php
                    $about_page = get_page_by_path( 'about' );
                    if ( $about_page && ! empty( $about_page->post_content ) ) :
                        echo wp_kses_post( apply_filters( 'the_content', $about_page->post_content ) );
                    else :
                        ?>
                        <p>I'm a developer with <?php echo esc_html( ds_get( 'ds_years_exp', '3' ) ); ?>+ years of hands-on experience building practical web systems, dashboards, and automations.</p>
                        <p>My work spans WordPress themes, custom PHP features, JavaScript interfaces, reporting workflows, and infrastructure that keeps projects maintainable after launch.</p>
                        <p>I care about clean execution: fast pages, editable content, clear admin workflows, and code that is easy to return to.</p>
                    <?php endif; ?>
                </div>

                <div class="grid sm:grid-cols-3 gap-4">
                    <div class="bg-surface border border-border rounded-xl p-5 hover:border-accent transition-colors">
                        <div class="w-9 h-9 rounded-lg bg-accent-light flex items-center justify-center text-accent mb-3"><?php echo ds_icon( 'code', 'w-4.5 h-4.5' ); ?></div>
                        <div class="font-display font-semibold text-sm text-ink mb-1.5">Software Engineering</div>
                        <p class="text-xs text-inkfaint leading-relaxed">WordPress, PHP, JavaScript, APIs, and maintainable frontend builds.</p>
                    </div>
                    <div class="bg-surface border border-border rounded-xl p-5 hover:border-amber transition-colors">
                        <div class="w-9 h-9 rounded-lg bg-amber-light flex items-center justify-center text-amber mb-3"><?php echo ds_icon( 'database', 'w-4.5 h-4.5' ); ?></div>
                        <div class="font-display font-semibold text-sm text-ink mb-1.5">Data Analysis</div>
                        <p class="text-xs text-inkfaint leading-relaxed">Dashboards, reporting, SQL workflows, and business visibility.</p>
                    </div>
                    <div class="bg-surface border border-border rounded-xl p-5 hover:border-green transition-colors">
                        <div class="w-9 h-9 rounded-lg bg-green-light flex items-center justify-center text-green mb-3"><?php echo ds_icon( 'server', 'w-4.5 h-4.5' ); ?></div>
                        <div class="font-display font-semibold text-sm text-ink mb-1.5">Infrastructure</div>
                        <p class="text-xs text-inkfaint leading-relaxed">Deployment, hosting, CI/CD, performance, and uptime habits.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
