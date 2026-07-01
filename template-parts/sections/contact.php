<section id="contact" class="py-14 sm:py-16 lg:py-20 border-t border-border bg-bg">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid lg:grid-cols-[0.85fr_1.15fr] gap-8 lg:gap-12">
            <div class="ds-reveal">
                <div class="inline-flex items-center gap-2 font-mono text-xs text-accent mb-4">
                    <span class="w-5 h-px bg-accent"></span> <?php echo esc_html( ds_portfolio_option( 'contact_eyebrow' ) ); ?>
                </div>
                <h2 class="font-display font-bold text-3xl sm:text-4xl text-ink mb-5 leading-tight"><?php echo esc_html( ds_portfolio_option( 'contact_title' ) ); ?></h2>
                <p class="text-inkmuted leading-relaxed mb-6"><?php echo esc_html( ds_portfolio_option( 'contact_intro' ) ); ?></p>

                <div class="space-y-3">
                    <?php $email = ds_get( 'ds_email' ); ?>
                    <?php if ( $email ) : ?>
                        <a href="mailto:<?php echo antispambot( $email ); ?>" class="flex items-center gap-3 bg-surface border border-border rounded-xl px-4 py-3.5 hover:border-accent transition-colors group">
                            <span class="w-9 h-9 rounded-lg bg-surface2 flex items-center justify-center text-ink group-hover:bg-accent-light group-hover:text-accent transition-colors flex-shrink-0"><?php echo ds_icon( 'email', 'w-4 h-4' ); ?></span>
                            <span class="text-sm text-inkmuted group-hover:text-ink transition-colors"><?php echo esc_html( $email ); ?></span>
                        </a>
                    <?php endif; ?>
                    <?php $github = ds_get( 'ds_github' ); ?>
                    <?php if ( $github ) : ?>
                        <a href="<?php echo esc_url( $github ); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3 bg-surface border border-border rounded-xl px-4 py-3.5 hover:border-accent transition-colors group">
                            <span class="w-9 h-9 rounded-lg bg-surface2 flex items-center justify-center text-ink group-hover:bg-accent-light group-hover:text-accent transition-colors flex-shrink-0"><?php echo ds_icon( 'github', 'w-4 h-4' ); ?></span>
                            <span class="text-sm text-inkmuted group-hover:text-ink transition-colors">github.com/<?php echo esc_html( basename( $github ) ); ?></span>
                        </a>
                    <?php endif; ?>
                    <?php $linkedin = ds_get( 'ds_linkedin' ); ?>
                    <?php if ( $linkedin ) : ?>
                        <a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3 bg-surface border border-border rounded-xl px-4 py-3.5 hover:border-accent transition-colors group">
                            <span class="w-9 h-9 rounded-lg bg-surface2 flex items-center justify-center text-ink group-hover:bg-accent-light group-hover:text-accent transition-colors flex-shrink-0"><?php echo ds_icon( 'linkedin', 'w-4 h-4' ); ?></span>
                            <span class="text-sm text-inkmuted group-hover:text-ink transition-colors">Connect on LinkedIn</span>
                        </a>
                    <?php endif; ?>
                    <?php $location = ds_get( 'ds_location' ); ?>
                    <?php if ( $location ) : ?>
                        <div class="flex items-center gap-3 bg-surface border border-border rounded-xl px-4 py-3.5">
                            <span class="w-9 h-9 rounded-lg bg-surface2 flex items-center justify-center text-ink flex-shrink-0"><?php echo ds_icon( 'pin', 'w-4 h-4' ); ?></span>
                            <span class="text-sm text-inkmuted"><?php echo esc_html( $location ); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="ds-reveal" style="transition-delay:.08s">
                <form id="contact-form" class="space-y-5" novalidate aria-label="Contact form">
                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label for="contact-name" class="block font-mono text-xs uppercase tracking-wide text-inkfaint mb-2">Your name</label>
                            <input type="text" id="contact-name" name="name" required autocomplete="name" placeholder="Jane Smith" class="w-full bg-surface border border-border rounded-xl px-4 py-3 text-sm text-ink placeholder:text-inkfaint focus:outline-none focus:border-accent focus:ring-4 focus:ring-accent-light transition">
                        </div>
                        <div>
                            <label for="contact-email" class="block font-mono text-xs uppercase tracking-wide text-inkfaint mb-2">Email address</label>
                            <input type="email" id="contact-email" name="email" required autocomplete="email" placeholder="jane@company.com" class="w-full bg-surface border border-border rounded-xl px-4 py-3 text-sm text-ink placeholder:text-inkfaint focus:outline-none focus:border-accent focus:ring-4 focus:ring-accent-light transition">
                        </div>
                    </div>
                    <div>
                        <label for="contact-subject" class="block font-mono text-xs uppercase tracking-wide text-inkfaint mb-2">Subject</label>
                        <input type="text" id="contact-subject" name="subject" placeholder="Project inquiry / job opportunity / collaboration" class="w-full bg-surface border border-border rounded-xl px-4 py-3 text-sm text-ink placeholder:text-inkfaint focus:outline-none focus:border-accent focus:ring-4 focus:ring-accent-light transition">
                    </div>
                    <div>
                        <label for="contact-message" class="block font-mono text-xs uppercase tracking-wide text-inkfaint mb-2">Message</label>
                        <textarea id="contact-message" name="message" rows="6" required placeholder="Tell me about the project, role, or idea you have in mind..." class="w-full bg-surface border border-border rounded-xl px-4 py-3 text-sm text-ink placeholder:text-inkfaint focus:outline-none focus:border-accent focus:ring-4 focus:ring-accent-light transition resize-y"></textarea>
                    </div>

                    <input type="hidden" name="action" value="devstack_contact">
                    <input type="hidden" name="nonce" value="<?php echo wp_create_nonce( 'devstack_nonce' ); ?>">

                    <button type="submit" id="contact-submit" class="inline-flex items-center gap-2 bg-ink text-bg text-sm font-medium px-6 py-3.5 rounded-xl hover:bg-accent transition-colors shadow-soft disabled:opacity-60">
                        <?php echo ds_icon( 'send', 'w-4 h-4' ); ?>
                        <span id="submit-text" data-default-label="<?php echo esc_attr( ds_portfolio_option( 'contact_button_label' ) ); ?>"><?php echo esc_html( ds_portfolio_option( 'contact_button_label' ) ); ?></span>
                    </button>

                    <div id="form-feedback" role="alert" aria-live="polite" class="hidden font-mono text-sm px-4 py-3 rounded-xl"></div>
                </form>
            </div>
        </div>
    </div>
</section>
