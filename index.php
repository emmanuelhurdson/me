<?php
/**
 * DevStack Light - front page section loader.
 */
get_header();

$sections = [
    'hero',
    'about',
    'skills',
    'proficiency',
    'projects',
    'metrics',
    'experience',
    'writing',
    'contact',
];

foreach ( $sections as $section ) {
    get_template_part( 'template-parts/sections/' . $section );
}

get_footer();
