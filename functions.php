<?php
/**
 * DevStack Light Theme — functions.php
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'DEVSTACK_VERSION', '2.0.0' );
define( 'DEVSTACK_DIR', get_template_directory() );
define( 'DEVSTACK_URI', get_template_directory_uri() );

/* ============================================================
   THEME SETUP
   ============================================================ */
function devstack_setup() {
    load_theme_textdomain( 'devstack', DEVSTACK_DIR . '/languages' );

    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script',
    ] );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'responsive-embeds' );

    add_image_size( 'project-thumb', 800, 450, true );
    add_image_size( 'blog-thumb', 700, 400, true );

    register_nav_menus( [
        'primary' => __( 'Primary Navigation', 'devstack' ),
        'footer'  => __( 'Footer Navigation', 'devstack' ),
    ] );
}
add_action( 'after_setup_theme', 'devstack_setup' );


/* ============================================================
   ENQUEUE ASSETS
   ============================================================ */
function devstack_enqueue_assets() {

    // Tailwind CSS (CDN build w/ inline config — simplest reliable path for a
    // distributable WP theme with no Node build step required at install time)
    wp_enqueue_script( 'tailwindcss', 'https://cdn.tailwindcss.com/3.4.1', [], null, false );

    // Theme's own stylesheet (fonts, tokens, small custom layer) — loaded after
    wp_enqueue_style( 'devstack-style', get_stylesheet_uri(), [], DEVSTACK_VERSION );

    // Tailwind config + custom utility classes (must run before Tailwind scans the DOM is fine
    // since the CDN script re-scans on mutation, but we inline config immediately after it loads)
    wp_add_inline_script( 'tailwindcss', devstack_tailwind_config(), 'after' );

    wp_enqueue_script( 'devstack-main', DEVSTACK_URI . '/assets/js/main.js', [], DEVSTACK_VERSION, true );

    wp_localize_script( 'devstack-main', 'DevStack', [
        'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'devstack_nonce' ),
        'roles'    => ds_get( 'ds_role_titles', 'Software Engineer,Data Analyst,Infrastructure Architect' ),
    ] );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'devstack_enqueue_assets' );

/** Inline Tailwind config — extends default theme with DevStack tokens */
function devstack_tailwind_config() {
    return "
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            bg: '#FAFAF8',
            surface: '#FFFFFF',
            surface2: '#F2F1ED',
            border: '#E4E2DB',
            border2: '#D7D4C9',
            ink: '#1A2238',
            inkmuted: '#5B6178',
            inkfaint: '#9A9FAE',
            accent: { DEFAULT: '#2563EB', light: '#EFF4FF', dark: '#1D4ED8' },
            amber: { DEFAULT: '#D97706', light: '#FEF3E2' },
            green: { DEFAULT: '#059669', light: '#E7F7F1' },
          },
          fontFamily: {
            display: ['Sora', 'sans-serif'],
            body: ['Plus Jakarta Sans', 'sans-serif'],
            mono: ['JetBrains Mono', 'monospace'],
          },
          boxShadow: {
            soft: '0 1px 2px rgba(26,34,56,0.04), 0 4px 16px rgba(26,34,56,0.04)',
            card: '0 1px 3px rgba(26,34,56,0.06), 0 8px 24px rgba(26,34,56,0.06)',
            lift: '0 12px 32px rgba(26,34,56,0.10)',
          },
          borderRadius: { xl2: '1.25rem' },
        }
      }
    }";
}


/* ============================================================
   CUSTOM POST TYPES
   ============================================================ */
function devstack_register_cpt_project() {
    register_post_type( 'ds_project', [
        'labels' => [
            'name' => __( 'Projects', 'devstack' ), 'singular_name' => __( 'Project', 'devstack' ),
            'add_new_item' => __( 'Add New Project', 'devstack' ), 'edit_item' => __( 'Edit Project', 'devstack' ),
            'view_item' => __( 'View Project', 'devstack' ), 'search_items' => __( 'Search Projects', 'devstack' ),
            'not_found' => __( 'No projects found.', 'devstack' ), 'menu_name' => __( 'Projects', 'devstack' ),
        ],
        'public' => true, 'has_archive' => true, 'show_in_rest' => true,
        'supports' => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'revisions' ],
        'menu_icon' => 'dashicons-portfolio', 'rewrite' => [ 'slug' => 'projects' ],
    ] );
}
add_action( 'init', 'devstack_register_cpt_project' );

function devstack_register_project_taxonomy() {
    register_taxonomy( 'project_category', 'ds_project', [
        'labels' => [ 'name' => __( 'Project Categories', 'devstack' ), 'singular_name' => __( 'Project Category', 'devstack' ) ],
        'public' => true, 'hierarchical' => true, 'show_in_rest' => true, 'rewrite' => [ 'slug' => 'project-category' ],
    ] );
}
add_action( 'init', 'devstack_register_project_taxonomy' );

function devstack_register_tech_taxonomy() {
    register_taxonomy( 'tech_tag', [ 'ds_project', 'post' ], [
        'labels' => [ 'name' => __( 'Tech Tags', 'devstack' ), 'singular_name' => __( 'Tech Tag', 'devstack' ) ],
        'public' => true, 'hierarchical' => false, 'show_in_rest' => true, 'rewrite' => [ 'slug' => 'tech' ],
    ] );
}
add_action( 'init', 'devstack_register_tech_taxonomy' );


/* ============================================================
   PROJECT META BOXES
   ============================================================ */
function devstack_add_project_meta_boxes() {
    add_meta_box( 'ds_project_details', __( 'Project Details', 'devstack' ), 'devstack_project_details_callback', 'ds_project', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'devstack_add_project_meta_boxes' );

function devstack_project_details_callback( $post ) {
    wp_nonce_field( 'ds_save_project_meta', 'ds_project_nonce' );
    $fields = [
        'ds_github_url' => [ 'label' => 'GitHub URL', 'type' => 'url', 'placeholder' => 'https://github.com/...' ],
        'ds_live_url'   => [ 'label' => 'Live Demo URL', 'type' => 'url', 'placeholder' => 'https://...' ],
        'ds_case_study' => [ 'label' => 'Case Study URL', 'type' => 'url', 'placeholder' => 'https://...' ],
        'ds_year'       => [ 'label' => 'Year', 'type' => 'text', 'placeholder' => '2024' ],
        'ds_role'       => [ 'label' => 'Your Role', 'type' => 'text', 'placeholder' => 'Lead Engineer' ],
        'ds_tech_stack' => [ 'label' => 'Tech Stack (comma-separated)', 'type' => 'text', 'placeholder' => 'Python, PostgreSQL, Docker' ],
        'ds_featured'   => [ 'label' => 'Featured Project', 'type' => 'checkbox' ],
        'ds_impact'     => [ 'label' => 'Key Impact / Metric', 'type' => 'text', 'placeholder' => '40% faster query time' ],
    ];
    echo '<table class="form-table" style="padding:1rem 0">';
    foreach ( $fields as $key => $field ) {
        $val = get_post_meta( $post->ID, $key, true );
        echo '<tr><th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $field['label'] ) . '</label></th><td>';
        if ( $field['type'] === 'checkbox' ) {
            echo '<input type="checkbox" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" ' . checked( $val, '1', false ) . ' value="1">';
        } else {
            echo '<input type="' . esc_attr( $field['type'] ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $val ) . '" placeholder="' . esc_attr( $field['placeholder'] ?? '' ) . '" class="regular-text">';
        }
        echo '</td></tr>';
    }
    echo '</table>';
}

function devstack_save_project_meta( $post_id ) {
    if ( ! isset( $_POST['ds_project_nonce'] ) || ! wp_verify_nonce( $_POST['ds_project_nonce'], 'ds_save_project_meta' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;
    $fields = [ 'ds_github_url', 'ds_live_url', 'ds_case_study', 'ds_year', 'ds_role', 'ds_tech_stack', 'ds_featured', 'ds_impact' ];
    foreach ( $fields as $key ) {
        if ( $key === 'ds_featured' ) {
            update_post_meta( $post_id, $key, isset( $_POST[$key] ) ? '1' : '0' );
        } elseif ( isset( $_POST[$key] ) ) {
            update_post_meta( $post_id, $key, sanitize_text_field( $_POST[$key] ) );
        }
    }
}
add_action( 'save_post_ds_project', 'devstack_save_project_meta' );


/* ============================================================
   CUSTOMIZER OPTIONS
   ============================================================ */
function devstack_customizer( $wp_customize ) {

    $wp_customize->add_panel( 'ds_identity', [ 'title' => __( 'Portfolio Identity', 'devstack' ), 'priority' => 30 ] );

    $wp_customize->add_section( 'ds_personal', [ 'title' => __( 'Personal Info', 'devstack' ), 'panel' => 'ds_identity' ] );

    $personal_fields = [
        'ds_full_name'        => [ 'label' => 'Full Name', 'default' => 'Alex Morgan' ],
        'ds_short_bio'        => [ 'label' => 'Short Bio (hero)', 'default' => 'I build systems that scale, models that predict, and infrastructure that stays up.' ],
        'ds_role_titles'      => [ 'label' => 'Typed Roles (comma-separated)', 'default' => 'Software Engineer, Data Analyst, Infrastructure Architect' ],
        'ds_years_exp'        => [ 'label' => 'Years of Experience', 'default' => '3' ],
        'ds_location'         => [ 'label' => 'Location', 'default' => 'San Francisco, CA' ],
        'ds_email'            => [ 'label' => 'Email Address', 'default' => 'hello@yourname.dev' ],
        'ds_resume_url'       => [ 'label' => 'Resume / CV URL', 'default' => '#' ],
        'ds_stat1_num'        => [ 'label' => 'Hero Stat 1 Number', 'default' => '3+' ],
        'ds_stat1_label'      => [ 'label' => 'Hero Stat 1 Label', 'default' => 'Years Experience' ],
        'ds_stat2_num'        => [ 'label' => 'Hero Stat 2 Number', 'default' => '18+' ],
        'ds_stat2_label'      => [ 'label' => 'Hero Stat 2 Label', 'default' => 'Projects Shipped' ],
        'ds_stat3_num'        => [ 'label' => 'Hero Stat 3 Number', 'default' => '99.9%' ],
        'ds_stat3_label'      => [ 'label' => 'Hero Stat 3 Label', 'default' => 'Avg. Uptime' ],
    ];
    foreach ( $personal_fields as $key => $args ) {
        $wp_customize->add_setting( $key, [ 'default' => $args['default'], 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( $key, [ 'label' => $args['label'], 'section' => 'ds_personal', 'type' => 'text' ] );
    }

    $wp_customize->add_section( 'ds_social', [ 'title' => __( 'Social Links', 'devstack' ), 'panel' => 'ds_identity' ] );
    $social_fields = [ 'ds_github' => 'GitHub URL', 'ds_linkedin' => 'LinkedIn URL', 'ds_twitter' => 'Twitter / X URL', 'ds_kaggle' => 'Kaggle URL', 'ds_medium' => 'Medium / Blog URL' ];
    foreach ( $social_fields as $key => $label ) {
        $wp_customize->add_setting( $key, [ 'default' => '', 'sanitize_callback' => 'esc_url_raw' ] );
        $wp_customize->add_control( $key, [ 'label' => $label, 'section' => 'ds_social', 'type' => 'url' ] );
    }
}
add_action( 'customize_register', 'devstack_customizer' );


/* ============================================================
   TEMPLATE HELPERS
   ============================================================ */
function ds_get( $key, $fallback = '' ) {
    return get_theme_mod( $key, $fallback );
}

function ds_icon( $name, $class = 'w-4 h-4' ) {
    $icons = [
        'github'   => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/></svg>',
        'linkedin' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>',
        'twitter'  => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
        'email'    => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
        'external' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>',
        'arrow-up' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>',
        'arrow-right' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
        'calendar' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
        'clock'    => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
        'download' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>',
        'user'     => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
        'send'     => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>',
        'pin'      => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
        'menu'     => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>',
        'close'    => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
        'database' => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>',
        'server'   => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="8" rx="2" ry="2"/><rect x="2" y="14" width="20" height="8" rx="2" ry="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/></svg>',
        'code'     => '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
    ];
    return $icons[ $name ] ?? '';
}

function ds_reading_time( $post_id = null ) {
    $content = get_post_field( 'post_content', $post_id ?? get_the_ID() );
    $words   = str_word_count( strip_tags( $content ) );
    return max( 1, round( $words / 200 ) ) . ' min read';
}

function ds_project_tech_pills( $post_id ) {
    $stack = get_post_meta( $post_id, 'ds_tech_stack', true );
    if ( ! $stack ) return '';
    $items = array_map( 'trim', explode( ',', $stack ) );
    $out = '<div class="flex flex-wrap gap-2">';
    foreach ( $items as $item ) {
        $out .= '<span class="text-xs font-mono px-2.5 py-1 rounded-md bg-surface2 text-inkmuted border border-border">' . esc_html( $item ) . '</span>';
    }
    $out .= '</div>';
    return $out;
}

function ds_category_color( $category_slug ) {
    $map = [ 'software' => 'accent', 'data-analysis' => 'amber', 'infrastructure' => 'green', 'default' => 'inkmuted' ];
    return $map[ $category_slug ] ?? $map['default'];
}

function ds_portfolio_default_content() {
    return [
        'hero_eyebrow' => 'Available for new opportunities',
        'hero_primary_cta' => 'View my work',
        'hero_contact_cta' => 'Get in touch',
        'about_eyebrow' => 'About me',
        'about_title' => "Engineer, analyst,\ninfrastructure builder.",
        'about_body' => "<p>I'm a developer with hands-on experience building practical web systems, dashboards, and automations.</p>\n<p>My work spans WordPress themes, custom PHP features, JavaScript interfaces, reporting workflows, and infrastructure that keeps projects maintainable after launch.</p>\n<p>I care about clean execution: fast pages, editable content, clear admin workflows, and code that is easy to return to.</p>",
        'about_status_label' => 'Currently',
        'about_status_value' => 'Open to work',
        'about_cards' => "Software Engineering|accent|code|WordPress, PHP, JavaScript, APIs, and maintainable frontend builds.\nData Analysis|amber|database|Dashboards, reporting, SQL workflows, and business visibility.\nInfrastructure|green|server|Deployment, hosting, CI/CD, performance, and uptime habits.",
        'skills_eyebrow' => 'Technical skills',
        'skills_title' => 'The full stack.',
        'skills_intro' => 'A focused toolkit across frontend, backend, analytics, infrastructure, and production WordPress builds.',
        'skills_categories' => "Languages|accent|Python, JavaScript, TypeScript, PHP, SQL, HTML, CSS, React\nData & ML|amber|Pandas, NumPy, TensorFlow, Airflow\nInfrastructure & Cloud|green|AWS, Docker, Kubernetes, GitHub Actions, Linux\nDatabases & Backend|ink|PostgreSQL, MySQL, Redis, FastAPI, Django, WordPress",
        'proficiency_eyebrow' => 'Proficiency dashboard',
        'proficiency_title' => 'Impact in numbers.',
        'proficiency_intro' => 'A quick KPI view of delivery confidence, active focus areas, and the technologies tracked across the stack.',
        'skills_proficiency' => "Backend Development|90|accent\nData Analysis|84|amber\nCloud Infrastructure|82|green\nWordPress Development|88|accent\nAPI Integration|86|green",
        'projects_eyebrow' => 'Selected work',
        'projects_title' => "Things I've shipped.",
        'projects_archive_label' => 'All projects',
        'selected_work' => "Portfolio Dashboard|software|2026|WordPress, PHP, Tailwind CSS|Manual content editing|A custom WordPress portfolio system with editable skills, projects, history, and writing sections.|1|#|#|\nAnalytics Reporting Suite|data-analysis|2025|Python, SQL, Power BI|18+ shipped reports|A reporting workflow that turns raw business data into clear operational dashboards.|0|#|#|\nDeployment Automation Toolkit|infrastructure|2024|Docker, GitHub Actions, Linux|Faster releases|Reusable deployment scripts and CI checks for reliable project delivery.|0|#|#|",
        'experience_eyebrow' => 'Work history',
        'experience_title' => "Where I've built.",
        'work_history' => "DevStack Studio|Full Stack Developer|Independent / Contract|2023 - Present|Built WordPress, PHP, and JavaScript websites for clients; Created dashboards and business automation tools; Delivered maintainable themes and custom integrations\nData Projects|Data Analyst & Developer|Freelance|2022 - 2023|Prepared datasets for reporting and decision making; Built dashboards for tracking project and business metrics; Automated recurring reporting workflows\nWeb Support|Junior Web Developer|Contract|2021 - 2022|Maintained WordPress sites and fixed frontend bugs; Supported content updates and performance improvements; Helped convert designs into responsive pages",
        'writing_eyebrow' => 'Writing',
        'writing_title' => 'Thinking out loud.',
        'writing_archive_label' => 'All articles',
        'writing' => "How I structure a portfolio theme|WordPress|Jul 1, 2026|5 min read|Notes on splitting a WordPress front page into maintainable template sections.|#|\nMaking dashboards easier to maintain|Engineering|Jun 12, 2026|6 min read|A practical look at turning hard-coded portfolio content into dashboard-managed fields.|#|\nWhat I learned from 18+ projects|Career|May 20, 2026|4 min read|Patterns, habits, and technical choices that helped across real client work.|#|",
        'contact_eyebrow' => 'Get in touch',
        'contact_title' => "Let's build something together.",
        'contact_intro' => "I'm currently open to new opportunities, contract work, and technical collaboration.",
        'contact_button_label' => 'Send message',
    ];
}

function ds_portfolio_option( $key ) {
    $defaults = ds_portfolio_default_content();
    return get_option( 'ds_portfolio_' . $key, $defaults[ $key ] ?? '' );
}

function ds_portfolio_rich_text( $key ) {
    $content = ds_portfolio_option( $key );
    if ( trim( $content ) === '' ) {
        return '';
    }
    return wp_kses_post( apply_filters( 'the_content', $content ) );
}

function ds_clean_parts( $line, $limit = 0 ) {
    $parts = array_map( 'trim', explode( '|', $line ) );
    if ( $limit > 0 ) {
        $parts = array_pad( array_slice( $parts, 0, $limit ), $limit, '' );
    }
    return $parts;
}

function ds_split_items( $value, $separator = ',' ) {
    $items = array_map( 'trim', explode( $separator, (string) $value ) );
    return array_values( array_filter( $items, 'strlen' ) );
}

function ds_get_skill_categories() {
    $rows = preg_split( '/\r\n|\r|\n/', ds_portfolio_option( 'skills_categories' ) );
    $items = [];
    foreach ( $rows as $row ) {
        if ( trim( $row ) === '' ) continue;
        [ $label, $color, $skills ] = ds_clean_parts( $row, 3 );
        $items[] = [
            'label' => $label,
            'color' => $color ?: 'accent',
            'items' => ds_split_items( $skills ),
        ];
    }
    return $items;
}

function ds_get_skill_proficiencies() {
    $rows = preg_split( '/\r\n|\r|\n/', ds_portfolio_option( 'skills_proficiency' ) );
    $items = [];
    foreach ( $rows as $row ) {
        if ( trim( $row ) === '' ) continue;
        [ $name, $pct, $color ] = ds_clean_parts( $row, 3 );
        $items[] = [
            'name' => $name,
            'pct' => max( 0, min( 100, absint( $pct ) ) ),
            'color' => $color ?: 'accent',
        ];
    }
    return $items;
}

function ds_get_manual_projects() {
    $rows = preg_split( '/\r\n|\r|\n/', ds_portfolio_option( 'selected_work' ) );
    $items = [];
    foreach ( $rows as $row ) {
        if ( trim( $row ) === '' ) continue;
        [ $title, $category, $year, $tech, $impact, $desc, $featured, $github, $live, $image ] = ds_clean_parts( $row, 10 );
        $items[] = compact( 'title', 'category', 'year', 'tech', 'impact', 'desc', 'featured', 'github', 'live', 'image' );
    }
    return $items;
}

function ds_get_work_history() {
    $rows = preg_split( '/\r\n|\r|\n/', ds_portfolio_option( 'work_history' ) );
    $items = [];
    foreach ( $rows as $i => $row ) {
        if ( trim( $row ) === '' ) continue;
        [ $short, $role, $company, $period, $points ] = ds_clean_parts( $row, 5 );
        $items[] = [
            'id' => 'exp-' . ( $i + 1 ),
            'short' => $short,
            'role' => $role,
            'company' => $company,
            'period' => $period,
            'points' => ds_split_items( $points, ';' ),
        ];
    }
    return $items;
}

function ds_get_manual_writing() {
    $rows = preg_split( '/\r\n|\r|\n/', ds_portfolio_option( 'writing' ) );
    $items = [];
    foreach ( $rows as $row ) {
        if ( trim( $row ) === '' ) continue;
        [ $title, $category, $date, $read, $excerpt, $url, $image ] = ds_clean_parts( $row, 7 );
        $items[] = compact( 'title', 'category', 'date', 'read', 'excerpt', 'url', 'image' );
    }
    return $items;
}

function ds_get_about_cards() {
    $rows = preg_split( '/\r\n|\r|\n/', ds_portfolio_option( 'about_cards' ) );
    $items = [];
    foreach ( $rows as $row ) {
        if ( trim( $row ) === '' ) continue;
        [ $title, $color, $icon, $desc ] = ds_clean_parts( $row, 4 );
        $items[] = [
            'title' => $title,
            'color' => $color ?: 'accent',
            'icon' => $icon ?: 'code',
            'desc' => $desc,
        ];
    }
    return $items;
}

function devstack_portfolio_admin_menu() {
    add_menu_page(
        __( 'DevStack CMS', 'devstack' ),
        __( 'DevStack', 'devstack' ),
        'edit_theme_options',
        'devstack-portfolio-sections',
        'devstack_portfolio_admin_page',
        'dashicons-editor-code',
        3
    );

    add_submenu_page(
        'devstack-portfolio-sections',
        __( 'Portfolio CMS', 'devstack' ),
        __( 'Portfolio CMS', 'devstack' ),
        'edit_theme_options',
        'devstack-portfolio-sections',
        'devstack_portfolio_admin_page'
    );

    add_submenu_page(
        'devstack-portfolio-sections',
        __( 'Identity', 'devstack' ),
        __( 'Identity', 'devstack' ),
        'edit_theme_options',
        'customize.php?autofocus[panel]=ds_identity'
    );
}
add_action( 'admin_menu', 'devstack_portfolio_admin_menu' );

function devstack_save_portfolio_sections() {
    if ( ! current_user_can( 'edit_theme_options' ) ) {
        wp_die( esc_html__( 'You do not have permission to edit portfolio sections.', 'devstack' ) );
    }

    check_admin_referer( 'devstack_portfolio_sections' );

    foreach ( array_keys( ds_portfolio_default_content() ) as $key ) {
        update_option( 'ds_portfolio_' . $key, wp_kses_post( wp_unslash( $_POST[ $key ] ?? '' ) ) );
    }

    wp_safe_redirect( add_query_arg( [ 'page' => 'devstack-portfolio-sections', 'updated' => 'true' ], admin_url( 'admin.php' ) ) );
    exit;
}
add_action( 'admin_post_devstack_save_portfolio_sections', 'devstack_save_portfolio_sections' );

function devstack_portfolio_admin_page() {
    $sections = [
        'hero' => [
            'title' => __( 'Hero', 'devstack' ),
            'eyebrow' => __( 'Intro Section', 'devstack' ),
            'help' => __( 'Hero identity still comes from Identity, but the visible label and buttons are managed here.', 'devstack' ),
            'fields' => [
                'hero_eyebrow' => [ 'label' => __( 'Status Label', 'devstack' ), 'type' => 'text' ],
                'hero_primary_cta' => [ 'label' => __( 'Primary Button Label', 'devstack' ), 'type' => 'text' ],
                'hero_contact_cta' => [ 'label' => __( 'Contact Link Label', 'devstack' ), 'type' => 'text' ],
            ],
        ],
        'about' => [
            'title' => __( 'About', 'devstack' ),
            'eyebrow' => __( 'About Section', 'devstack' ),
            'help' => __( 'Use the rich text editor for the main about copy. Basic formatting, paragraphs, and links are supported.', 'devstack' ),
            'fields' => [
                'about_eyebrow' => [ 'label' => __( 'Eyebrow Label', 'devstack' ), 'type' => 'text' ],
                'about_title' => [ 'label' => __( 'Heading', 'devstack' ), 'type' => 'textarea', 'rows' => 2 ],
                'about_body' => [ 'label' => __( 'About Body', 'devstack' ), 'type' => 'editor' ],
                'about_status_label' => [ 'label' => __( 'Status Small Label', 'devstack' ), 'type' => 'text' ],
                'about_status_value' => [ 'label' => __( 'Status Text', 'devstack' ), 'type' => 'text' ],
                'about_cards' => [
                    'label' => __( 'Capability Cards', 'devstack' ),
                    'type' => 'textarea',
                    'rows' => 4,
                    'help' => __( 'Format: Title|color|icon|description. Icons available here: code, database, server.', 'devstack' ),
                    'example' => 'Software Engineering|accent|code|WordPress, PHP, JavaScript, APIs.',
                    'code' => true,
                ],
            ],
        ],
        'skills' => [
            'title' => __( 'Technical Skills', 'devstack' ),
            'eyebrow' => __( 'Skills Section', 'devstack' ),
            'help' => __( 'Edit the heading and each skill group. One group per line.', 'devstack' ),
            'fields' => [
                'skills_eyebrow' => [ 'label' => __( 'Eyebrow Label', 'devstack' ), 'type' => 'text' ],
                'skills_title' => [ 'label' => __( 'Heading', 'devstack' ), 'type' => 'text' ],
                'skills_intro' => [ 'label' => __( 'Intro Copy', 'devstack' ), 'type' => 'textarea', 'rows' => 3 ],
                'skills_categories' => [
                    'label' => __( 'Skill Groups', 'devstack' ),
                    'type' => 'textarea',
                    'rows' => 7,
                    'help' => __( 'Format: Category|color|skill, skill, skill', 'devstack' ),
                    'example' => 'Languages|accent|PHP, JavaScript, SQL',
                    'code' => true,
                ],
            ],
        ],
        'proficiency' => [
            'title' => __( 'Proficiency Dashboard', 'devstack' ),
            'eyebrow' => __( 'Dashboard KPIs', 'devstack' ),
            'help' => __( 'Manage the dashboard heading and proficiency metrics.', 'devstack' ),
            'fields' => [
                'proficiency_eyebrow' => [ 'label' => __( 'Eyebrow Label', 'devstack' ), 'type' => 'text' ],
                'proficiency_title' => [ 'label' => __( 'Heading', 'devstack' ), 'type' => 'text' ],
                'proficiency_intro' => [ 'label' => __( 'Intro Copy', 'devstack' ), 'type' => 'textarea', 'rows' => 3 ],
                'skills_proficiency' => [
                    'label' => __( 'Proficiency Rows', 'devstack' ),
                    'type' => 'textarea',
                    'rows' => 6,
                    'help' => __( 'Format: Skill name|percentage|color', 'devstack' ),
                    'example' => 'WordPress Development|88|accent',
                    'code' => true,
                ],
            ],
        ],
        'projects' => [
            'title' => __( 'Selected Work', 'devstack' ),
            'eyebrow' => __( 'Projects Grid', 'devstack' ),
            'help' => __( 'Manage section labels and project cards. One project per line.', 'devstack' ),
            'fields' => [
                'projects_eyebrow' => [ 'label' => __( 'Eyebrow Label', 'devstack' ), 'type' => 'text' ],
                'projects_title' => [ 'label' => __( 'Heading', 'devstack' ), 'type' => 'text' ],
                'projects_archive_label' => [ 'label' => __( 'Archive Link Label', 'devstack' ), 'type' => 'text' ],
                'selected_work' => [
                    'label' => __( 'Project Cards', 'devstack' ),
                    'type' => 'textarea',
                    'rows' => 8,
                    'help' => __( 'Format: Title|category|year|tech list|impact|description|featured 1/0|github url|live url|image url', 'devstack' ),
                    'example' => 'Portfolio Dashboard|software|2026|WordPress, PHP|Manual editing|A dashboard-managed portfolio.|1|#|#|',
                    'code' => true,
                ],
            ],
        ],
        'experience' => [
            'title' => __( 'Experience', 'devstack' ),
            'eyebrow' => __( 'Experience Tabs', 'devstack' ),
            'help' => __( 'Manage section labels and work history tab content.', 'devstack' ),
            'fields' => [
                'experience_eyebrow' => [ 'label' => __( 'Eyebrow Label', 'devstack' ), 'type' => 'text' ],
                'experience_title' => [ 'label' => __( 'Heading', 'devstack' ), 'type' => 'text' ],
                'work_history' => [
                    'label' => __( 'Work History Rows', 'devstack' ),
                    'type' => 'textarea',
                    'rows' => 7,
                    'help' => __( 'Format: Short tab label|role|company|period|bullet; bullet; bullet', 'devstack' ),
                    'example' => 'Studio|Full Stack Developer|Contract|2023 - Present|Built WordPress sites; Created dashboards',
                    'code' => true,
                ],
            ],
        ],
        'writing' => [
            'title' => __( 'Writing', 'devstack' ),
            'eyebrow' => __( 'Writing Cards', 'devstack' ),
            'help' => __( 'Manage section labels and manually featured writing cards.', 'devstack' ),
            'fields' => [
                'writing_eyebrow' => [ 'label' => __( 'Eyebrow Label', 'devstack' ), 'type' => 'text' ],
                'writing_title' => [ 'label' => __( 'Heading', 'devstack' ), 'type' => 'text' ],
                'writing_archive_label' => [ 'label' => __( 'Archive Link Label', 'devstack' ), 'type' => 'text' ],
                'writing' => [
                    'label' => __( 'Writing Cards', 'devstack' ),
                    'type' => 'textarea',
                    'rows' => 7,
                    'help' => __( 'Format: Title|category|date|read time|excerpt|url|image url', 'devstack' ),
                    'example' => 'How I build portfolio themes|WordPress|Jul 1, 2026|5 min read|Short excerpt.|#|',
                    'code' => true,
                ],
            ],
        ],
        'contact' => [
            'title' => __( 'Contact', 'devstack' ),
            'eyebrow' => __( 'Get In Touch', 'devstack' ),
            'help' => __( 'Manage the visible contact section labels. Contact links still use Identity social fields.', 'devstack' ),
            'fields' => [
                'contact_eyebrow' => [ 'label' => __( 'Eyebrow Label', 'devstack' ), 'type' => 'text' ],
                'contact_title' => [ 'label' => __( 'Heading', 'devstack' ), 'type' => 'text' ],
                'contact_intro' => [ 'label' => __( 'Intro Copy', 'devstack' ), 'type' => 'textarea', 'rows' => 3 ],
                'contact_button_label' => [ 'label' => __( 'Submit Button Label', 'devstack' ), 'type' => 'text' ],
            ],
        ],
    ];

    $quick_stats = [
        [
            'label' => __( 'Skill Groups', 'devstack' ),
            'value' => count( ds_get_skill_categories() ),
            'tone'  => 'blue',
        ],
        [
            'label' => __( 'Selected Work', 'devstack' ),
            'value' => count( ds_get_manual_projects() ),
            'tone'  => 'amber',
        ],
        [
            'label' => __( 'Work Roles', 'devstack' ),
            'value' => count( ds_get_work_history() ),
            'tone'  => 'green',
        ],
        [
            'label' => __( 'Writing Cards', 'devstack' ),
            'value' => count( ds_get_manual_writing() ),
            'tone'  => 'ink',
        ],
    ];
    ?>
    <style>
        .ds-admin-wrap {
            margin: 24px 20px 0 0;
            color: #1A2238;
        }
        .ds-admin-hero {
            background: #111827;
            border-radius: 10px;
            color: #fff;
            display: grid;
            gap: 24px;
            grid-template-columns: minmax(0, 1fr) auto;
            margin-bottom: 20px;
            overflow: hidden;
            padding: 28px;
            position: relative;
        }
        .ds-admin-hero:before {
            background-image: linear-gradient(rgba(255,255,255,.06) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.06) 1px, transparent 1px);
            background-size: 24px 24px;
            content: "";
            inset: 0;
            opacity: .55;
            position: absolute;
        }
        .ds-admin-hero > * {
            position: relative;
            z-index: 1;
        }
        .ds-admin-eyebrow {
            color: #93C5FD;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .08em;
            margin: 0 0 8px;
            text-transform: uppercase;
        }
        .ds-admin-title {
            color: inherit;
            font-size: 32px;
            line-height: 1.1;
            margin: 0 0 10px;
        }
        .ds-admin-copy {
            color: rgba(255,255,255,.68);
            font-size: 14px;
            margin: 0;
            max-width: 720px;
        }
        .ds-admin-actions {
            align-items: end;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: flex-end;
        }
        .ds-admin-button {
            align-items: center;
            background: #fff;
            border-radius: 6px;
            color: #111827;
            display: inline-flex;
            font-weight: 700;
            min-height: 36px;
            padding: 0 14px;
            text-decoration: none;
        }
        .ds-admin-button.secondary {
            background: rgba(255,255,255,.08);
            color: #fff;
        }
        .ds-admin-stats {
            display: grid;
            gap: 12px;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            margin-bottom: 20px;
        }
        .ds-admin-stat {
            background: #fff;
            border: 1px solid #dcdcde;
            border-radius: 8px;
            padding: 16px;
        }
        .ds-admin-stat strong {
            display: block;
            font-size: 28px;
            line-height: 1;
            margin-bottom: 6px;
        }
        .ds-admin-stat span {
            color: #646970;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .05em;
            text-transform: uppercase;
        }
        .ds-admin-grid {
            display: grid;
            gap: 20px;
            grid-template-columns: 220px minmax(0, 1fr);
        }
        .ds-admin-nav {
            align-self: start;
            background: #fff;
            border: 1px solid #dcdcde;
            border-radius: 8px;
            padding: 8px;
            position: sticky;
            top: 48px;
        }
        .ds-admin-nav a {
            border-radius: 6px;
            color: #1A2238;
            display: block;
            font-weight: 700;
            padding: 10px 12px;
            text-decoration: none;
        }
        .ds-admin-nav a:hover {
            background: #EFF4FF;
            color: #2563EB;
        }
        .ds-admin-card {
            background: #fff;
            border: 1px solid #dcdcde;
            border-radius: 8px;
            margin-bottom: 16px;
            overflow: hidden;
        }
        .ds-admin-card-head {
            border-bottom: 1px solid #dcdcde;
            padding: 18px 20px;
        }
        .ds-admin-card-head h2 {
            font-size: 20px;
            margin: 0 0 6px;
        }
        .ds-admin-card-body {
            padding: 20px;
        }
        .ds-admin-help {
            color: #646970;
            margin: 0 0 12px;
        }
        .ds-admin-example {
            background: #f6f7f7;
            border: 1px solid #dcdcde;
            border-radius: 6px;
            color: #50575e;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 12px;
            margin: 0 0 12px;
            padding: 10px 12px;
        }
        .ds-admin-field {
            margin-bottom: 18px;
        }
        .ds-admin-field:last-child {
            margin-bottom: 0;
        }
        .ds-admin-field label {
            display: block;
            font-weight: 700;
            margin-bottom: 7px;
        }
        .ds-admin-field .description {
            margin: 8px 0 0;
        }
        .ds-admin-input {
            border-radius: 6px;
            min-height: 38px;
        }
        .ds-admin-textarea {
            border-radius: 6px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            min-height: 150px;
        }
        .ds-admin-textarea.is-plain {
            font-family: inherit;
            min-height: 90px;
        }
        .ds-admin-save {
            background: #fff;
            border: 1px solid #dcdcde;
            border-radius: 8px;
            bottom: 0;
            margin-top: 16px;
            padding: 14px 20px;
            position: sticky;
        }
        @media (max-width: 960px) {
            .ds-admin-hero,
            .ds-admin-grid,
            .ds-admin-stats {
                grid-template-columns: 1fr;
            }
            .ds-admin-actions {
                justify-content: flex-start;
            }
            .ds-admin-nav {
                position: static;
            }
        }
    </style>

    <div class="wrap ds-admin-wrap">
        <?php if ( isset( $_GET['updated'] ) ) : ?>
            <div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Portfolio sections saved.', 'devstack' ); ?></p></div>
        <?php endif; ?>

        <div class="ds-admin-hero">
            <div>
                <p class="ds-admin-eyebrow"><?php esc_html_e( 'DevStack Portfolio CMS', 'devstack' ); ?></p>
                <h1 class="ds-admin-title"><?php esc_html_e( 'Edit the portfolio like the site is built.', 'devstack' ); ?></h1>
                <p class="ds-admin-copy"><?php esc_html_e( 'Manage the homepage sections that power your technical skills, selected work, work history, and writing cards. Each line becomes one visible item on the front end.', 'devstack' ); ?></p>
            </div>
            <div class="ds-admin-actions">
                <a class="ds-admin-button secondary" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View Site', 'devstack' ); ?></a>
                <a class="ds-admin-button" href="<?php echo esc_url( admin_url( 'customize.php?autofocus[panel]=ds_identity' ) ); ?>"><?php esc_html_e( 'Edit Identity', 'devstack' ); ?></a>
            </div>
        </div>

        <div class="ds-admin-stats">
            <?php foreach ( $quick_stats as $stat ) : ?>
                <div class="ds-admin-stat">
                    <strong><?php echo esc_html( $stat['value'] ); ?></strong>
                    <span><?php echo esc_html( $stat['label'] ); ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
            <input type="hidden" name="action" value="devstack_save_portfolio_sections">
            <?php wp_nonce_field( 'devstack_portfolio_sections' ); ?>
            <div class="ds-admin-grid">
                <nav class="ds-admin-nav" aria-label="<?php esc_attr_e( 'Portfolio CMS sections', 'devstack' ); ?>">
                    <?php foreach ( $sections as $key => $section ) : ?>
                        <a href="#ds-section-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $section['title'] ); ?></a>
                    <?php endforeach; ?>
                </nav>

                <div>
                    <?php foreach ( $sections as $section_key => $section ) : ?>
                        <section class="ds-admin-card" id="ds-section-<?php echo esc_attr( $section_key ); ?>">
                            <div class="ds-admin-card-head">
                                <p class="ds-admin-eyebrow"><?php echo esc_html( $section['eyebrow'] ); ?></p>
                                <h2><?php echo esc_html( $section['title'] ); ?></h2>
                                <p class="ds-admin-help"><?php echo esc_html( $section['help'] ); ?></p>
                            </div>
                            <div class="ds-admin-card-body">
                                <?php foreach ( $section['fields'] as $field_key => $field ) : ?>
                                    <div class="ds-admin-field">
                                        <label for="<?php echo esc_attr( 'ds-field-' . $field_key ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
                                        <?php if ( ! empty( $field['example'] ) ) : ?>
                                            <p class="ds-admin-example"><?php echo esc_html( $field['example'] ); ?></p>
                                        <?php endif; ?>
                                        <?php if ( ! empty( $field['help'] ) ) : ?>
                                            <p class="description"><?php echo esc_html( $field['help'] ); ?></p>
                                        <?php endif; ?>
                                        <?php
                                        $value = ds_portfolio_option( $field_key );
                                        $type  = $field['type'] ?? 'text';
                                        if ( $type === 'editor' ) {
                                            wp_editor(
                                                $value,
                                                'ds_field_' . sanitize_key( $field_key ),
                                                [
                                                    'textarea_name' => $field_key,
                                                    'textarea_rows' => 8,
                                                    'media_buttons' => false,
                                                    'teeny'         => true,
                                                ]
                                            );
                                        } elseif ( $type === 'textarea' ) {
                                            $classes = 'large-text ds-admin-textarea' . ( ! empty( $field['code'] ) ? ' code' : ' is-plain' );
                                            ?>
                                            <textarea id="<?php echo esc_attr( 'ds-field-' . $field_key ); ?>" name="<?php echo esc_attr( $field_key ); ?>" rows="<?php echo esc_attr( $field['rows'] ?? 4 ); ?>" class="<?php echo esc_attr( $classes ); ?>"><?php echo esc_textarea( $value ); ?></textarea>
                                            <?php
                                        } else {
                                            ?>
                                            <input id="<?php echo esc_attr( 'ds-field-' . $field_key ); ?>" type="<?php echo esc_attr( $type ); ?>" name="<?php echo esc_attr( $field_key ); ?>" value="<?php echo esc_attr( $value ); ?>" class="regular-text ds-admin-input">
                                            <?php
                                        }
                                        ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </section>
                    <?php endforeach; ?>

                    <div class="ds-admin-save">
                        <?php submit_button( __( 'Save Portfolio CMS', 'devstack' ), 'primary', 'submit', false ); ?>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php
}


/* ============================================================
   CONTACT FORM HANDLER (AJAX)
   ============================================================ */
function devstack_handle_contact() {
    check_ajax_referer( 'devstack_nonce', 'nonce' );

    $name    = sanitize_text_field( $_POST['name'] ?? '' );
    $email   = sanitize_email( $_POST['email'] ?? '' );
    $subject = sanitize_text_field( $_POST['subject'] ?? 'Portfolio Contact' );
    $message = sanitize_textarea_field( $_POST['message'] ?? '' );

    if ( empty( $name ) || empty( $email ) || empty( $message ) ) {
        wp_send_json_error( [ 'message' => 'All fields are required.' ] );
    }
    if ( ! is_email( $email ) ) {
        wp_send_json_error( [ 'message' => 'Please enter a valid email address.' ] );
    }

    $to      = 'emmanuel1opiyo@gmail.com';
    $headers = [ 'Content-Type: text/html; charset=UTF-8', 'From: ' . sanitize_text_field( $name ) . ' <' . $email . '>', 'Reply-To: ' . $email ];
    $body  = '<h2>New message from your portfolio</h2>';
    $body .= '<p><strong>Name:</strong> ' . esc_html( $name ) . '</p>';
    $body .= '<p><strong>Email:</strong> ' . esc_html( $email ) . '</p>';
    $body .= '<p><strong>Subject:</strong> ' . esc_html( $subject ) . '</p>';
    $body .= '<p><strong>Message:</strong><br>' . nl2br( esc_html( $message ) ) . '</p>';

    $sent = wp_mail( $to, '[Portfolio] ' . $subject, $body, $headers );

    if ( $sent ) {
        wp_send_json_success( [ 'message' => "Message sent! I'll be in touch shortly." ] );
    } else {
        wp_send_json_error( [ 'message' => 'Something went wrong. Please email directly.' ] );
    }
}
add_action( 'wp_ajax_devstack_contact', 'devstack_handle_contact' );
add_action( 'wp_ajax_nopriv_devstack_contact', 'devstack_handle_contact' );


/* ============================================================
   WIDGETS
   ============================================================ */
function devstack_register_sidebars() {
    register_sidebar( [
        'name' => __( 'Blog Sidebar', 'devstack' ), 'id' => 'blog-sidebar',
        'before_widget' => '<div id="%1$s" class="widget %2$s bg-surface border border-border rounded-2xl p-6 mb-6">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="font-mono text-xs uppercase tracking-wider text-inkfaint mb-4">',
        'after_title' => '</h4>',
    ] );
    register_sidebar( [
        'name' => __( 'Footer Widget Area', 'devstack' ), 'id' => 'footer-widgets',
        'before_widget' => '<div id="%1$s" class="widget %2$s">', 'after_widget' => '</div>',
        'before_title' => '<h4 class="font-mono text-xs uppercase tracking-wider text-inkfaint mb-4">', 'after_title' => '</h4>',
    ] );
}
add_action( 'widgets_init', 'devstack_register_sidebars' );


/* ============================================================
   MISC
   ============================================================ */
function devstack_excerpt_length( $length ) { return is_admin() ? $length : 22; }
add_filter( 'excerpt_length', 'devstack_excerpt_length' );

function devstack_excerpt_more( $more ) { return '&hellip;'; }
add_filter( 'excerpt_more', 'devstack_excerpt_more' );

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

function devstack_block_editor_assets() {
    add_theme_support( 'editor-color-palette', [
        [ 'name' => 'Accent Blue', 'slug' => 'accent', 'color' => '#2563EB' ],
        [ 'name' => 'Amber', 'slug' => 'amber', 'color' => '#D97706' ],
        [ 'name' => 'Green', 'slug' => 'green', 'color' => '#059669' ],
        [ 'name' => 'Ink', 'slug' => 'ink', 'color' => '#1A2238' ],
        [ 'name' => 'Surface', 'slug' => 'surface', 'color' => '#FFFFFF' ],
        [ 'name' => 'Background', 'slug' => 'bg', 'color' => '#FAFAF8' ],
    ] );
}
add_action( 'after_setup_theme', 'devstack_block_editor_assets' );
