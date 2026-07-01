</main><!-- #main -->

<?php
    $fname = ds_get('ds_full_name', get_bloginfo('name'));
    $fparts = explode(' ', trim($fname));
    $finitials = '';
    foreach (array_slice($fparts, 0, 2) as $p) $finitials .= strtoupper($p[0] ?? '');
?>

<!-- ===================== FOOTER ===================== -->
<footer id="site-footer" class="bg-ink text-bg/90 pt-16 pb-8 mt-24">
    <div class="max-w-6xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-12 border-b border-white/10">

            <!-- Brand -->
            <div class="md:col-span-1">
                <a href="<?php echo esc_url( home_url('/') ); ?>" class="inline-flex items-center gap-2.5 mb-4">
                    <span class="w-9 h-9 rounded-lg bg-accent flex items-center justify-center font-mono font-semibold text-xs text-white flex-shrink-0">
                        <?php echo esc_html($finitials ?: 'DS'); ?>
                    </span>
                    <span class="font-display font-semibold text-base text-white">
                        <?php echo esc_html($fparts[0] ?? ''); ?><?php if (count($fparts) > 1) : ?><span class="text-accent">.<?php echo esc_html(strtolower($fparts[1])); ?></span><?php endif; ?>
                    </span>
                </a>
                <p class="text-sm text-white/50 leading-relaxed max-w-xs">
                    <?php echo esc_html( ds_get('ds_short_bio', 'Building systems that scale, models that predict, and infrastructure that stays up.') ); ?>
                </p>

                <div class="flex gap-2.5 mt-5">
                    <?php
                    $socials = [ 'ds_github' => 'github', 'ds_linkedin' => 'linkedin', 'ds_twitter' => 'twitter' ];
                    foreach ($socials as $key => $icon) :
                        $url = ds_get($key);
                        if ($url) :
                    ?>
                        <a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer"
                           class="w-9 h-9 rounded-lg bg-white/5 hover:bg-accent flex items-center justify-center text-white/60 hover:text-white transition-colors">
                            <?php echo ds_icon($icon, 'w-4 h-4'); ?>
                        </a>
                    <?php endif; endforeach; ?>
                    <?php $email = ds_get('ds_email'); if ($email) : ?>
                        <a href="mailto:<?php echo antispambot($email); ?>"
                           class="w-9 h-9 rounded-lg bg-white/5 hover:bg-accent flex items-center justify-center text-white/60 hover:text-white transition-colors">
                            <?php echo ds_icon('email', 'w-4 h-4'); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Nav -->
            <div>
                <p class="font-mono text-xs uppercase tracking-wider text-white/40 mb-4"><?php esc_html_e('Navigation', 'devstack'); ?></p>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="#about" class="text-white/60 hover:text-white transition-colors"><?php esc_html_e('About', 'devstack'); ?></a></li>
                    <li><a href="#skills" class="text-white/60 hover:text-white transition-colors"><?php esc_html_e('Skills', 'devstack'); ?></a></li>
                    <li><a href="#projects" class="text-white/60 hover:text-white transition-colors"><?php esc_html_e('Projects', 'devstack'); ?></a></li>
                    <li><a href="#experience" class="text-white/60 hover:text-white transition-colors"><?php esc_html_e('Experience', 'devstack'); ?></a></li>
                    <li><a href="#contact" class="text-white/60 hover:text-white transition-colors"><?php esc_html_e('Contact', 'devstack'); ?></a></li>
                </ul>
            </div>

            <!-- Specializations -->
            <div>
                <p class="font-mono text-xs uppercase tracking-wider text-white/40 mb-4"><?php esc_html_e('Specializations', 'devstack'); ?></p>
                <ul class="space-y-2.5 text-sm">
                    <li class="text-white/60">Software Engineering</li>
                    <li class="text-white/60">Data Analysis &amp; ML</li>
                    <li class="text-white/60">Cloud Infrastructure</li>
                    <li class="text-white/60">DevOps / CI/CD</li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <p class="font-mono text-xs uppercase tracking-wider text-white/40 mb-4"><?php esc_html_e('Contact', 'devstack'); ?></p>
                <ul class="space-y-2.5 text-sm">
                    <?php $email = ds_get('ds_email'); if ($email) : ?>
                        <li><a href="mailto:<?php echo antispambot($email); ?>" class="text-white/60 hover:text-white transition-colors"><?php echo esc_html($email); ?></a></li>
                    <?php endif; ?>
                    <?php $loc = ds_get('ds_location'); if ($loc) : ?>
                        <li class="text-white/40"><?php echo esc_html($loc); ?></li>
                    <?php endif; ?>
                </ul>
                <a href="#contact" class="inline-flex items-center gap-2 mt-4 text-sm font-medium text-accent hover:text-white transition-colors">
                    Send a message <?php echo ds_icon('arrow-right', 'w-3.5 h-3.5'); ?>
                </a>
            </div>

        </div>

        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-8">
            <p class="font-mono text-xs text-white/40">
                &copy; <?php echo date('Y'); ?> <span class="text-white/70"><?php echo esc_html($fname); ?></span>. <?php esc_html_e('Built with WordPress.', 'devstack'); ?>
            </p>
            <?php
            wp_nav_menu([
                'theme_location' => 'footer', 'container' => false, 'depth' => 1, 'fallback_cb' => false,
                'items_wrap' => '<ul class="flex gap-6 text-xs text-white/40">%3$s</ul>',
                'link_before' => '<span class="hover:text-white transition-colors">', 'link_after' => '</span>',
            ]);
            ?>
        </div>
    </div>
</footer>

<!-- Back to top -->
<button id="backToTop" aria-label="<?php esc_attr_e('Back to top', 'devstack'); ?>"
    class="fixed bottom-6 right-6 z-40 w-11 h-11 rounded-xl bg-ink text-bg shadow-lift flex items-center justify-center opacity-0 translate-y-2 pointer-events-none transition-all duration-200 hover:bg-accent">
    <?php echo ds_icon('arrow-up', 'w-4 h-4'); ?>
</button>

<?php wp_footer(); ?>
</body>
</html>
