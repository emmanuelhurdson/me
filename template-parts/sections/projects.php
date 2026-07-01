<?php $manual_projects = ds_get_manual_projects(); ?>
<section id="projects" class="py-14 sm:py-16 lg:py-20 border-t border-border bg-bg">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-8 ds-reveal">
            <div>
                <div class="inline-flex items-center gap-2 font-mono text-xs text-accent mb-4">
                    <span class="w-5 h-px bg-accent"></span> <?php echo esc_html( ds_portfolio_option( 'projects_eyebrow' ) ); ?>
                </div>
                <h2 class="font-display font-bold text-3xl sm:text-4xl text-ink"><?php echo esc_html( ds_portfolio_option( 'projects_title' ) ); ?></h2>
            </div>
            <?php if ( get_post_type_archive_link( 'ds_project' ) ) : ?>
                <a href="<?php echo esc_url( get_post_type_archive_link( 'ds_project' ) ); ?>" class="inline-flex items-center gap-2 text-sm font-medium text-ink border border-border px-4 py-2.5 rounded-xl hover:border-ink transition-colors">
                    <?php echo esc_html( ds_portfolio_option( 'projects_archive_label' ) ); ?> <?php echo ds_icon( 'arrow-right', 'w-3.5 h-3.5' ); ?>
                </a>
            <?php endif; ?>
        </div>

        <div class="flex flex-wrap gap-2 mb-8 ds-reveal" role="tablist" aria-label="Filter projects by category">
            <button class="filter-btn is-active font-mono text-xs font-medium px-4 py-2 rounded-full border border-ink bg-ink text-bg transition-colors" data-filter="all" role="tab" aria-selected="true">All</button>
            <button class="filter-btn font-mono text-xs font-medium px-4 py-2 rounded-full border border-border text-inkmuted hover:border-ink hover:text-ink transition-colors" data-filter="software" role="tab" aria-selected="false">Software</button>
            <button class="filter-btn font-mono text-xs font-medium px-4 py-2 rounded-full border border-border text-inkmuted hover:border-ink hover:text-ink transition-colors" data-filter="data-analysis" role="tab" aria-selected="false">Data &amp; ML</button>
            <button class="filter-btn font-mono text-xs font-medium px-4 py-2 rounded-full border border-border text-inkmuted hover:border-ink hover:text-ink transition-colors" data-filter="infrastructure" role="tab" aria-selected="false">Infrastructure</button>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5" id="projects-grid">
            <?php foreach ( $manual_projects as $project ) : ?>
                <?php
                $category  = $project['category'] ?: 'software';
                $color     = ds_category_color( $category );
                $is_featured = $project['featured'] === '1';
                ?>
                <article class="project-card group ds-reveal <?php echo $is_featured ? 'lg:col-span-2' : ''; ?> bg-surface border border-border rounded-2xl overflow-hidden hover:shadow-lift hover:-translate-y-1 transition-all" data-category="<?php echo esc_attr( $category ); ?>">
                    <div class="relative aspect-[16/9] bg-surface2 overflow-hidden">
                        <?php if ( ! empty( $project['image'] ) ) : ?>
                            <img src="<?php echo esc_url( $project['image'] ); ?>" alt="<?php echo esc_attr( $project['title'] ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <?php else : ?>
                            <div class="absolute inset-0 flex items-center justify-center text-inkfaint font-mono text-xs">Add image URL in dashboard</div>
                        <?php endif; ?>
                        <span class="absolute top-3 left-3 text-xs font-mono px-2.5 py-1 rounded-full bg-bg/90 text-<?php echo esc_attr( $color ); ?> border border-border backdrop-blur-sm"><?php echo esc_html( ucwords( str_replace( '-', ' ', $category ) ) ); ?></span>
                    </div>
                    <div class="p-6 flex flex-col">
                        <div class="flex items-center justify-between mb-3">
                            <?php if ( $project['impact'] ) : ?>
                                <span class="text-xs font-mono px-2.5 py-1 rounded-md bg-green-light text-green"><?php echo esc_html( $project['impact'] ); ?></span>
                            <?php else : ?>
                                <span></span>
                            <?php endif; ?>
                            <?php if ( $project['year'] ) : ?><span class="font-mono text-xs text-inkfaint"><?php echo esc_html( $project['year'] ); ?></span><?php endif; ?>
                        </div>
                        <h3 class="font-display font-semibold text-lg text-ink mb-2"><?php echo esc_html( $project['title'] ); ?></h3>
                        <p class="text-sm text-inkmuted leading-relaxed mb-4"><?php echo esc_html( $project['desc'] ); ?></p>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ( ds_split_items( $project['tech'] ) as $tech ) : ?>
                                <span class="text-xs font-mono px-2.5 py-1 rounded-md bg-surface2 text-inkmuted border border-border"><?php echo esc_html( $tech ); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="flex items-center justify-between mt-5 pt-4 border-t border-border">
                            <div class="flex gap-4">
                                <?php if ( $project['github'] && $project['github'] !== '#' ) : ?>
                                    <a href="<?php echo esc_url( $project['github'] ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-mono text-inkmuted hover:text-accent transition-colors"><?php echo ds_icon( 'github', 'w-3.5 h-3.5' ); ?> Code</a>
                                <?php endif; ?>
                                <?php if ( $project['live'] && $project['live'] !== '#' ) : ?>
                                    <a href="<?php echo esc_url( $project['live'] ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-mono text-inkmuted hover:text-accent transition-colors"><?php echo ds_icon( 'external', 'w-3.5 h-3.5' ); ?> Live</a>
                                <?php endif; ?>
                            </div>
                            <span class="text-xs font-medium text-ink border border-border px-3 py-1.5 rounded-lg">Case study</span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
