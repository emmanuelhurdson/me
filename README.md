# DevStack Light — WordPress Theme

A clean, light Tailwind CSS portfolio theme for software engineers specialising in data analysis and infrastructure.

## Installation

1. Zip the `devstack-theme` folder
2. Go to **wp-admin → Appearance → Themes → Add New → Upload Theme**
3. Upload the zip and activate

## Configuration

**Appearance → Customize → Portfolio Identity:**

| Section | What you set |
|---|---|
| Personal Info | Name, bio, typed roles, years of experience, email, resume URL, hero stats |
| Social Links | GitHub, LinkedIn, Twitter/X, Kaggle, Medium |

## Projects (Custom Post Type)

**Projects → Add New.** Each project has:

- Featured image
- GitHub URL, Live Demo URL, Case Study URL
- Year, Role, Tech Stack (comma-separated)
- Key Impact metric (e.g. "40% faster queries")
- Featured toggle (spans 2 grid columns)
- Project Category taxonomy (Software / Data Analysis / Infrastructure)

## Menus

**Appearance → Menus:**
- **Primary Navigation** → top nav bar
- **Footer Navigation** → footer links row

## Tailwind CSS

Loaded via the official CDN script (`cdn.tailwindcss.com/3.4.1`) with a custom inline config that registers the DevStack colour tokens, fonts, and shadows. No build step required.

For production, swap to the Tailwind CLI build: `npx tailwindcss -i ./assets/css/input.css -o ./assets/css/tailwind.css --minify` and update `devstack_enqueue_assets()` in `functions.php`.

## Homepage Sections

Hero → About → Skills → Projects → Metrics → Experience → Writing → Contact

Section content (skills, experience, demo data) lives directly in `index.php` and can be edited there or replaced with ACF/custom fields.

## Requirements

- WordPress 6.0+
- PHP 8.0+
