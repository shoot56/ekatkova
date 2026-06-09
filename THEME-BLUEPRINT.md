# WordPress Theme Blueprint (ACF + Gutenberg Block Architecture)

A reusable, framework-agnostic description of how this theme is structured, so it can be
used as a **starting point for new projects**. It documents the conventions, the asset
pipeline, the block system, ACF wiring, custom post types, shared helpers, and step-by-step
recipes for the most common tasks.

> Naming note: throughout this document the example theme prefix is `yellowhead_project`
> (PHP), the block namespace is `yh/`, and the text domain is `yellowhead-project`.
> When bootstrapping a new project, do a global find/replace of these three tokens
> (see [§13 Porting to a new project](#13-porting-to-a-new-project)).

---

## Table of contents

1. [Design philosophy](#1-design-philosophy)
2. [Directory map](#2-directory-map)
3. [Bootstrap: functions.php and the inc/ layer](#3-bootstrap-functionsphp-and-the-inc-layer)
4. [Asset pipeline (SCSS → CSS, JS, cache busting)](#4-asset-pipeline)
5. [Global SCSS architecture](#5-global-scss-architecture)
6. [JavaScript architecture](#6-javascript-architecture)
7. [The block system (the core idea)](#7-the-block-system)
8. [ACF: Local JSON, options, field access](#8-acf-local-json-options-field-access)
9. [Custom post types](#9-custom-post-types)
10. [Shared helpers (reuse-first)](#10-shared-helpers)
11. [theme.json and the editor](#11-themejson-and-the-editor)
12. [Conventions and rules](#12-conventions-and-rules)
13. [Porting to a new project](#13-porting-to-a-new-project)
14. [Recipes (copy/paste workflows)](#14-recipes)

---

## 1. Design philosophy

The theme is a **classic PHP theme** (not a full block theme) that uses **ACF-powered
Gutenberg blocks** as the page-building system. Content editors compose pages from custom
blocks in the editor; developers ship the markup, styles, and behavior for each block.

It follows **5 strict layers** with one-directional dependencies:

| Layer            | Location                          | Responsibility                                  |
|------------------|-----------------------------------|-------------------------------------------------|
| Presentation     | `*.php`, `template-parts/`         | Templates; call the Application layer only       |
| Block            | `blocks/<name>/`                  | Self-contained UI blocks; isolated from each other |
| Application      | `inc/*.php`                       | Services for templates and blocks (helpers, enqueue, CPTs) |
| Data             | `acf-json/*.json`                 | ACF field definitions (version-controlled)       |
| Asset            | `scss/`, `css/`, `js/`            | Styling and interactivity                        |

Hard rules that keep it clean:

- A **block must not depend on another block**.
- **Templates contain no business logic** — they call helpers in `inc/`.
- **Helpers do not depend on a specific template**.
- **No circular SCSS imports.**
- DRY: if something appears 2+ times, extract it (PHP helper, SCSS mixin, shared component).

---

## 2. Directory map

```
theme-root/
├── functions.php            # Bootstrap: theme supports + require inc/*
├── style.css                # Theme header metadata only (not the real stylesheet)
├── theme.json               # Gutenberg editor config (palette, typography, layout)
├── header.php / footer.php  # Global chrome (footer renders modals + wp_footer)
├── index.php page.php single.php archive.php search.php 404.php  # Template hierarchy
├── single-<cpt>.php         # Per-CPT single templates
├── page-templates/          # Custom page templates (Template Name header)
├── template-parts/          # Reusable template fragments (content-*.php, etc.)
│
├── inc/                     # APPLICATION layer
│   ├── scripts.php          # ALL asset enqueueing
│   ├── acf.php              # Block auto-registration, ACF JSON paths, options page
│   ├── helpers.php          # Shared utilities (SVG, excerpts, modals, reusable blocks)
│   ├── init-cpt.php         # CPT loader (lists post-types files)
│   ├── post-types/          # One file per custom post type
│   ├── template-tags.php    # Presentational template tags
│   ├── template-functions.php  # WP hooks/filters
│   ├── customizer.php       # Customizer settings
│   ├── walkers.php          # Custom nav menu walkers
│   ├── custom-header.php seo-robots.php jetpack.php
│   └── background-sections.php  # Feature module example
│
├── blocks/                  # BLOCK layer — one folder per block
│   └── <block-name>/
│       ├── block.json       # Registration + supports + asset references
│       ├── block-render.php # Server-side markup (ACF mode: preview)
│       ├── style.scss       # Source styles (compiled to style.css here)
│       ├── style.css(.map)  # Compiled output (committed)
│       ├── view-script.js   # Optional front-end JS for the block
│       └── block-image-preview.png  # Optional editor preview image
│
├── acf-json/                # DATA layer — ACF field group JSON (auto-synced)
│
├── scss/                    # ASSET sources (global)
│   ├── _variable.scss       # Variables, breakpoints, mixins, functions
│   ├── _reset.scss _components.scss _header.scss _footer.scss ...
│   └── style.scss           # Master import file → compiles to css/style.css
├── css/                     # Compiled global CSS + vendor CSS (committed)
├── js/                      # Theme JS + vendor JS
├── images/                  # icons.svg / socials.svg sprites + raster assets
│
├── languages/               # i18n
├── package.json             # Dev-only: Sass compile script
└── docs/                    # In-repo documentation
```

**Important:** there is **no build step on production**. Compiled CSS (and source maps)
are committed to the repo. Production servers serve the committed `css/` and per-block
`style.css` files as-is.

---

## 3. Bootstrap: functions.php and the inc/ layer

`functions.php` does two things and nothing else:

1. Registers theme supports inside an `after_setup_theme` callback
   (`title-tag`, `post-thumbnails`, `html5`, `custom-logo`, nav menus, text domain).
2. `require`s each module from `inc/` in a deliberate order.

```php
define( '_S_VERSION', '1.0.5' ); // bump on each release

function yellowhead_project_setup() {
    load_theme_textdomain( 'yellowhead-project', get_template_directory() . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', /* ... */ ) );
    register_nav_menus( array(
        'header-menu' => esc_html__( 'Header menu', 'yellowhead-project' ),
        'footer-menu' => esc_html__( 'Footer menu', 'yellowhead-project' ),
    ) );
    add_theme_support( 'custom-logo', array( /* ... */ ) );
}
add_action( 'after_setup_theme', 'yellowhead_project_setup' );

require get_template_directory() . '/inc/scripts.php';       // enqueue
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/template-functions.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/acf.php';           // blocks + ACF
require get_template_directory() . '/inc/helpers.php';       // shared utilities
require get_template_directory() . '/inc/init-cpt.php';      // custom post types
require get_template_directory() . '/inc/walkers.php';
require get_template_directory() . '/inc/background-sections.php'; // feature module
```

**Convention:** every new cross-cutting feature gets its own file in `inc/` and a single
`require` line here. Keep `functions.php` as a manifest, not an implementation.

---

## 4. Asset pipeline

### 4.1 The single Sass command

`package.json` defines one dev-only script:

```json
{
  "scripts": { "compile-scss": "sass blocks:blocks scss:css --watch" },
  "devDependencies": { "sass": "^1.94.0" }
}
```

This maps **two source→output pairs** in watch mode:

- `blocks:blocks` — every `blocks/<name>/style.scss` compiles **in place** to
  `blocks/<name>/style.css` (+ `.map`).
- `scss:css` — every top-level `scss/*.scss` compiles to `css/*.css` (+ `.map`).

> Files prefixed with `_` (e.g. `_variable.scss`) are Sass partials and are **not**
> compiled to their own file; they are `@import`ed by `style.scss`.

Run during development:

```bash
npm install
npm run compile-scss   # watches and rebuilds on save
```

Commit the resulting `.css` and `.css.map` files.

### 4.2 Where styles are enqueued

All enqueueing lives in `inc/scripts.php` (Application layer). Two style "channels":

1. **Global stylesheet** — `css/style.css` (compiled from `scss/style.scss`) is enqueued
   on every page with handle `style`. This holds the reset, components, header, footer,
   and other global partials.

2. **Per-block stylesheets** — each block references its own CSS via `block.json`
   (`"style": ["file:./style.css"]`). WordPress registers and conditionally loads it only
   when the block is present on the page. Blocks can also explicitly call
   `wp_enqueue_style('<auto-handle>')` inside their render template.

Conditional, page-type-specific styles are loaded with `is_singular()`, `is_404()`,
`is_search()` checks — e.g. a single-post template pulls in the Blog Feed block's CSS to
reuse its "related articles" styling.

### 4.3 Cache busting with filemtime()

**Never hardcode version strings.** Every enqueue uses the file modification time so the
browser cache invalidates automatically whenever the file changes:

```php
wp_enqueue_style(
    'style',
    get_template_directory_uri() . '/css/style.css',
    array(),
    filemtime( get_template_directory() . '/css/style.css' ), // cache bust
    false
);
```

The same `filemtime()` pattern is used for scripts and for the SVG sprite URLs.

### 4.4 Keep block CSS as linked files

By default WordPress may inline small `block.json` stylesheets. This theme disables that so
block styles stay as cacheable linked files:

```php
add_filter( 'styles_inline_size_limit', '__return_zero' );
```

---

## 5. Global SCSS architecture

### 5.1 Master import file

`scss/style.scss` is the only top-level entry that becomes `css/style.css`. Import order
matters (variables/mixins first, structure last):

```scss
@import '_variable';   // 1. variables, breakpoints, mixins, functions (MUST be first)
@import "_reset";      // 2. reset
@import "_components";  // 3. shared UI components (.btn, .glass-effect, .container ...)
@import "_header";     // 4. layout sections
@import "_footer";
@import "_bg";         // 5. effects
@import "_blog";
@import "_career";
@import "search";

// A block whose CSS is intentionally bundled globally instead of per-block:
@import "../blocks/contact-form/style";
```

> Note the last line: most blocks ship their own `style.css`, but you can opt a block into
> the global bundle by importing its partial here instead (useful when the block's CSS is
> needed even where the block isn't rendered).

### 5.2 _variable.scss is the design-token hub

It contains the **breakpoint mixins**, **color tokens**, **font tokens**, and helper
**functions/mixins**. Always use these instead of raw values.

Responsive mixins (use these, never raw media queries):

```scss
@include desktop    { /* max-width: 1350px */ }
@include desktop-sm { /* max-width: 1200px */ }
@include tablet     { /* max-width: 991px  */ }
@include mobile     { /* max-width: 767px  */ }
@include mobile-sm  { /* max-width: 575px  */ }
@include mf-desktop { /* min-width: 992px  */ }
@include mf-tablet  { /* min-width: 768px  */ }
```

Color and font tokens (examples):

```scss
$clr-base: #0A1428;  $clr-primary: #FFDD0C;  $clr-white: #FAFAFA; /* ... */
$font-family-primary:   'Montserrat', sans-serif;
$font-family-secondary: 'Bricolage Grotesque', sans-serif;
```

Fluid type helper:

```scss
@function px-to-rem($size) { @return $size / 16 * 1rem; }

@mixin font-rem-min($size, $min-size) {
    $size-rem: px-to-rem($size);
    $min-px: if(unitless($min-size), $min-size * 1px, $min-size);
    font-size: clamp($min-px, $size-rem, $size-rem);
}

.title { @include font-rem-min(24, 18); } // 24px ideal, never below 18px
```

### 5.3 BEM naming (strict)

`.block__element--modifier`. Block styles use a block-specific prefix so they never leak:
`.faq-block`, `.faq-block__item`, `.faq-block__item--active`. Avoid `!important`.

---

## 6. JavaScript architecture

### 6.1 Global scripts

Enqueued in `inc/scripts.php` and loaded site-wide:

- **Vendor**: `swiper-bundle.min.js` (sliders), `fancybox.umd.js` (lightbox/modals).
- **Main**: `js/jquery.main.js` — primary theme behavior (depends on `jquery`, `fancybox`).
- **Feature scripts**: e.g. `js/sticky-sections.js`.

jQuery is available (WordPress core dependency). Vendor versions are pinned where needed.

### 6.2 Per-block scripts (viewScript)

A block declares its front-end JS in `block.json`:

```json
{ "viewScript": "file:./view-script.js" }
```

WordPress loads it only when the block is on the page. This is the preferred place for
block behavior. Small, self-contained behavior can also be an inline IIFE inside
`block-render.php` (see the FAQ block accordion) — fine for trivial blocks, but prefer
`view-script.js` for anything non-trivial.

### 6.3 AJAX + wp_localize_script pattern

Dynamic blocks (feeds, filters, load-more) talk to `admin-ajax.php`. The endpoint URL and a
nonce are injected into the block's view script. Because view scripts are registered lazily,
localize them on `wp_enqueue_scripts` at a **late priority (20)**, after the block's handle
exists:

```php
function yellowhead_project_blog_feed_view_script_data() {
    $blocks = \WP_Block_Type_Registry::get_instance()->get_all_registered();
    if ( ! isset( $blocks['yh/blog-feed'] ) ) return;
    foreach ( $blocks['yh/blog-feed']->view_script_handles as $handle ) {
        wp_localize_script( $handle, 'blogFeedData', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'blog_feed_nonce' ),
        ) );
    }
}
add_action( 'wp_enqueue_scripts', 'yellowhead_project_blog_feed_view_script_data', 20 );
```

On the JS side, send `action`, `nonce`, and params; on the PHP side, register
`wp_ajax_<action>` and `wp_ajax_nopriv_<action>` handlers and verify the nonce.

### 6.4 Editor-only scripts/styles

Block editor enhancements (custom block styles, post-type-scoped editor CSS) are enqueued
on `enqueue_block_editor_assets`. Admin styling uses `admin_enqueue_scripts`.

---

## 7. The block system

This is the heart of the theme. Understand this section and you can reproduce the whole
architecture.

### 7.1 Auto-registration (zero manual wiring)

`inc/acf.php` scans the `blocks/` directory and registers **every subfolder** that contains
a `block.json`. You never edit a central registry — **dropping a folder in `blocks/` is
enough**.

```php
if ( function_exists('acf_register_block_type') ) {
    add_action('acf/init', 'register_my_blocks');
}
function register_my_blocks() {
    $blocks = glob( STYLESHEETPATH . '/blocks/*' );
    if ( false === $blocks ) return;
    foreach ( $blocks as $block ) {
        if ( is_dir( $block ) ) {
            try {
                register_block_type( $block ); // reads block.json
            } catch ( Exception $e ) {
                error_log( 'Block registration failed for ' . $block . ': ' . $e->getMessage() );
            }
        }
    }
}
```

### 7.2 Custom editor categories

Blocks are grouped under custom categories registered via `block_categories_all`:

```php
// slug "yh_project"  → "Custom Blocks"
// slug "yh_lp_blocks" → "Landing Page"
```

`block.json` references one of these via its `"category"` field.

### 7.3 Anatomy of block.json

```json
{
  "$schema": "https://schemas.wp.org/trunk/block.json",
  "apiVersion": 3,
  "name": "yh/blog-feed",
  "title": "Blog Feed",
  "category": "yh_project",
  "icon": "admin-post",
  "description": "Posts with featured item, filters, search and load more.",
  "keywords": ["blog", "posts", "filter"],
  "acf": {
    "mode": "preview",
    "blockVersion": 3,
    "postTypes": ["page"],
    "renderTemplate": "block-render.php"
  },
  "supports": {
    "anchor": true,
    "align": false,
    "spacing": { "margin": true, "padding": true }
  },
  "style": ["file:./style.css"],
  "viewScript": "file:./view-script.js"
}
```

Field-by-field:

- **name** — `yh/<slug>` namespaced unique ID. Used everywhere (registry lookups, `do_blocks`).
- **category** — one of the custom categories above.
- **icon** — Dashicon name.
- **acf.mode** — `preview` renders the actual template in the editor (WYSIWYG editing).
- **acf.blockVersion** — ACF block API version (use `3`).
- **acf.postTypes** — optional allow-list of where the block may be inserted.
- **acf.renderTemplate** — the server render file (always `block-render.php` here).
- **supports** — toolbar features. `anchor` enables a custom HTML id; `spacing` exposes
  margin/padding controls; `align`/`color` can be restricted.
- **style** — per-block stylesheet (`file:` relative path).
- **viewScript** — per-block front-end JS (optional).

### 7.4 Anatomy of block-render.php

Every render template follows the same skeleton:

```php
<?php
/**
 * @param array  $block      Block settings and attributes.
 * @param string $content    Inner HTML (usually empty for ACF blocks).
 * @param bool   $is_preview True during editor AJAX preview.
 * @param int    $post_id    Post ID the block is saved to.
 */

// 1) Stable id, overridable by the "anchor" support.
$id = 'faq-block-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
    $id = $block['anchor'];
}

// 2) (optional) explicitly enqueue this block's registered style.
wp_enqueue_style( 'block-faq' );

// 3) Base class + editor className + ACF-driven modifiers (BEM).
$classes = 'faq-block';
if ( ! empty( $block['className'] ) ) {
    $classes .= ' ' . $block['className'];
}
if ( get_field( 'style' ) ) {
    $classes .= ' faq-block--style-' . get_field( 'style' );
}

// 4) Let WP build wrapper attributes (adds alignment/spacing classes, etc.).
$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => $classes ) );
?>

<?php if ( isset( $block['data']['preview_image_help'] ) ) : ?>
    <?php
    // 5a) Editor preview: show a static screenshot instead of full render.
    $fileUrl = str_replace( get_stylesheet_directory(), '', dirname( __FILE__ ) );
    echo '<img src="' . get_stylesheet_directory_uri() . $fileUrl . '/'
        . $block['data']['preview_image_help'] . '" style="width:100%;height:auto;">';
    ?>
<?php else : ?>
    <?php
    // 5b) Real render: read ACF fields and output escaped markup.
    $faq_title = get_field( 'faq_title' );
    $faq_items = get_field( 'faq_items' ); // repeater
    ?>
    <section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; ?>>
        <?php if ( $faq_title ) : ?>
            <h2 class="faq-block__title"><?php echo esc_html( $faq_title ); ?></h2>
        <?php endif; ?>
        <?php if ( $faq_items ) : foreach ( $faq_items as $item ) : ?>
            <div class="faq-block__item">
                <button class="faq-block__question"><?php echo esc_html( $item['question'] ); ?></button>
                <div class="faq-block__answer"><?php echo wp_kses_post( $item['answer'] ); ?></div>
            </div>
        <?php endforeach; endif; ?>
    </section>
<?php endif; ?>
```

Key points:

- **The "preview image" branch** lets the editor show a lightweight screenshot (referenced
  via the block's `example.attributes.data.preview_image_help` in `block.json`) instead of
  rendering a heavy/dynamic block in the inserter.
- **Always escape output**: `esc_html()`, `esc_attr()`, `esc_url()`, `wp_kses_post()`.
- **ACF access**: `get_field()` / `the_field()`, `have_rows()` + `get_sub_field()` for
  repeaters, `get_field('x', 'option')` for options-page fields.
- Optional **JSON-LD / Schema.org** can be emitted from the render (see FAQ block).

### 7.5 Block independence

A block may use `inc/helpers.php` utilities, but **must not reference another block's PHP,
classes, or markup**. Shared UI goes into `scss/_components.scss` or a helper, not into a
sibling block.

### 7.6 Modal integration (cross-block service)

Blocks that open modals don't render modal markup themselves. They push a descriptor into a
global store; a single `wp_footer` callback renders all unique modals once:

```php
// Inside a block render:
global $modal_storage;
$modal_storage = $modal_storage ?? array();
$modal_storage[] = array(
    'id'       => 'modal-' . $select_modal,
    'modal_id' => $select_modal, // a "modal" CPT post ID
);
```

The footer handler de-duplicates by `modal_id`, runs `do_blocks()` + `do_shortcode()` on
the modal post content, and prints `.modal-item` containers. Fancybox handles open/close.

---

## 8. ACF: Local JSON, options, field access

### 8.1 Local JSON sync (version-controlled fields)

Field groups are saved as JSON in `acf-json/` and loaded from there, so field definitions
live in git and sync across environments without DB exports:

```php
add_filter( 'acf/settings/save_json', fn() => get_stylesheet_directory() . '/acf-json' );
add_filter( 'acf/settings/load_json', function ( $paths ) {
    $paths = array( get_template_directory() . '/acf-json' );
    if ( is_child_theme() ) { $paths[] = get_stylesheet_directory() . '/acf-json'; }
    return $paths;
} );
```

Workflow: edit fields in the ACF UI → a JSON file is written to `acf-json/` → commit it.
On other machines ACF shows "Sync available" → click sync to import.

### 8.2 Options page

A global "Site Settings" options page is registered so site-wide fields (header/footer
content, social links, defaults) can be edited:

```php
add_action( 'acf/init', function () {
    if ( function_exists( 'acf_add_options_page' ) ) {
        acf_add_options_page( array(
            'page_title' => 'Site Settings',
            'menu_title' => 'Site Settings',
            'post_id'    => 'options',
            'redirect'   => false,
        ) );
    }
} );
```

Read with `get_field( 'name', 'option' )`.

### 8.3 Field access cheatsheet

```php
get_field('name');               // current post/page
the_field('name');               // echo
get_field('name', $post_id);     // specific post
get_field('name', 'option');     // options page
have_rows('repeater') / get_sub_field('child'); // repeaters
get_field('name', $item->ID);    // nav menu items (in walkers)
```

---

## 9. Custom post types

CPTs use a **loader + one-file-per-type** pattern so each type is isolated.

`inc/init-cpt.php` lists the files; each is loaded via `get_template_part`:

```php
add_action( 'after_setup_theme', 'load_custom_post_type_files' );
function load_custom_post_type_files() {
    $cpt_files = apply_filters( 'load_custom_post_type_files', array(
        'inc/post-types/modals',
        'inc/post-types/team',
        'inc/post-types/testimonial',
        'inc/post-types/success-story',
        // ... add new CPT files here
    ) );
    foreach ( $cpt_files as $cpt_file ) { get_template_part( $cpt_file ); }
}
add_action( 'after_switch_theme', fn() => flush_rewrite_rules() );
```

Each `inc/post-types/<slug>.php` registers exactly one CPT on `init`:

```php
add_action( 'init', 'slug_cpt' );
if ( ! function_exists( 'slug_cpt' ) ) :
function slug_cpt() {
    register_post_type( 'slug', array(
        'labels'       => array( /* ... */ ),
        'public'       => true,
        'show_in_rest' => true,            // enable Gutenberg
        'supports'     => array( 'title', 'editor', 'thumbnail' ),
        'menu_icon'    => 'dashicons-...',
    ) );
}
endif;
```

Single templates follow the hierarchy: `single-<slug>.php`. Per-CPT styles/scripts are
enqueued conditionally in `inc/scripts.php` (`is_singular('slug')`).

---

## 10. Shared helpers

`inc/helpers.php` is the reuse hub. Check it (and `docs/03-reuse-catalog.md`) **before
writing new utilities**. Notable helpers:

- **`sprite_svg( $name, $w = 24, $h = 24, $return = '' )`** — output an icon from
  `images/icons.svg` via `<use xlink:href>`; cache-busted with `filemtime`. Pass a truthy
  `$return` to get the string instead of echoing.
- **`sprite_svg_social( $name, $w = 22, $h = 22, $return = '' )`** — same, from
  `images/socials.svg`.
- **`get_excerpt_trim( $num_words = 20, $more = '...', $post_id = '' )`** — trimmed excerpt.
- **`extract_youtube_id( $url )`** / **`yellowhead_project_get_video_fancybox_url( $url )`**
  — normalize video URLs for Fancybox (YouTube/Vimeo/direct).
- **Modal store** — `global $modal_storage` + the `wp_footer` renderer (see §7.6).
- **Reusable block helpers** — `yellowhead_project_get_reusable_block( $identifier )` /
  `..._by_slug( $slug )` fetch a published `wp_block` by slug or ID, enabling global
  "after content" sections (e.g. injected after related posts on single posts).

The **SVG sprite system** is the standard way to render icons — add a `<symbol id="...">`
to `images/icons.svg`, then call `sprite_svg('id')`. Never inline raw SVG per use.

---

## 11. theme.json and the editor

`theme.json` configures the Block Editor: color palette, typography presets, spacing, and
layout `contentSize`/`wideSize`. It controls editor defaults and the options shown to
editors. Because this is a classic theme, `theme.json` complements (rather than replaces)
the SCSS pipeline — design tokens are mirrored between `theme.json` and `_variable.scss`.

> `theme.json` Global Styles are global; there is no built-in per-post-type styling. For
> editor styling scoped to a specific post type, enqueue a conditional editor stylesheet on
> `enqueue_block_editor_assets` after checking `get_current_screen()->post_type`.

---

## 12. Conventions and rules

- **English only** in all code comments, PHPDoc, and commit messages.
- **PHP naming**: theme functions `yellowhead_project_*()`; descriptive `$snake_case`
  variables; `Pascal_Case` classes.
- **CSS/SCSS**: BEM `.block__element--modifier`; block-prefixed classes; mixins for
  breakpoints; tokens for colors/fonts; no magic numbers.
- **JS**: `camelCase`; `UPPER_SNAKE` constants.
- **Escape all output** and sanitize all input; verify nonces for forms/AJAX; check
  capabilities for privileged actions.
- **No hardcoded URLs** — use `get_template_directory_uri()` / `get_stylesheet_directory_uri()`.
- **No inline styles/scripts in templates** — enqueue via `inc/scripts.php` (trivial
  block-scoped IIFEs in a render template are the only tolerated exception).
- **No direct SQL** — use `WP_Query`, `get_posts()`, the options API.
- **DRY** — extract anything used 2+ times.
- **Cache bust with `filemtime()`**, never manual version strings, for theme assets.

---

## 13. Porting to a new project

To reuse this as a starter, the minimum changes are:

1. **Rename tokens** (global find/replace, case-sensitive):
   - PHP prefix `yellowhead_project` → `your_theme`
   - Block namespace `yh/` → `yt/` (and the `name` in every `block.json`)
   - Text domain `yellowhead-project` → `your-theme`
   - Constant `_S_VERSION` value, and editor category slugs (`yh_project`, `yh_lp_blocks`).
2. Update `style.css` header (Theme Name, Author, Version) and `theme.json` palette/fonts.
3. Replace `images/icons.svg` / `socials.svg` with your sprites; update `_variable.scss`
   tokens to match the new design.
4. Trim `blocks/` to the blocks you need (each is self-contained — safe to delete folders).
5. Trim `inc/post-types/` and the list in `inc/init-cpt.php`.
6. Reset `acf-json/` (delete groups you don't need; re-sync from the ACF UI).
7. `npm install && npm run compile-scss`, then commit compiled CSS.

What you keep for free: auto block registration, ACF Local JSON wiring, the options page,
the CPT loader, the modal system, the SVG sprite helpers, the asset/cache-busting pattern,
and the SCSS token/mixin system.

---

## 14. Recipes

### 14.1 Add a new block

1. Create `blocks/<slug>/` with:
   - `block.json` — set `name: "yh/<slug>"`, `category`, `acf.renderTemplate`,
     `supports`, `style: ["file:./style.css"]`, and `viewScript` if needed.
   - `block-render.php` — follow the skeleton in §7.4.
   - `style.scss` — BEM, block-prefixed.
2. In the ACF UI, create a field group and set its **Location** to
   *Block → is equal to → <Block Title>*. The JSON saves to `acf-json/`; commit it.
3. Run `npm run compile-scss` (produces `blocks/<slug>/style.css`); commit it.
4. Done — the block auto-registers; no PHP wiring needed.
5. (Optional) add `block-image-preview.png` + the `example` block in `block.json`, and
   handle the preview branch in the render template.

### 14.2 Add a block with AJAX

- Add `view-script.js` + `"viewScript"` in `block.json`.
- Localize the URL/nonce at priority 20 (§6.3).
- Register `wp_ajax_<action>` / `wp_ajax_nopriv_<action>` handlers (in the block's render
  file's enqueue path or a dedicated `inc/` module), verify the nonce, return JSON.

### 14.3 Add a custom post type

- Create `inc/post-types/<slug>.php` (one CPT, registered on `init`, `show_in_rest: true`).
- Add `'inc/post-types/<slug>'` to the array in `inc/init-cpt.php`.
- Add `single-<slug>.php` if it needs a dedicated template.
- Activate the theme once (or visit Settings → Permalinks) to flush rewrite rules.

### 14.4 Add a global style partial

- Create `scss/_<name>.scss`.
- `@import "_<name>";` in `scss/style.scss` (after `_variable`, respecting order).
- `npm run compile-scss`; commit `css/style.css`.

### 14.5 Add a vendor library (CSS/JS)

- Drop files in `css/` and `js/`.
- Enqueue in `inc/scripts.php` with `filemtime()` versioning and correct dependencies.
- Pin a fixed version string only for true third-party vendor files where `filemtime`
  isn't meaningful.

---

*This blueprint describes patterns, not a specific feature set. When in doubt, prefer the
existing helper/component/mixin over a new one, keep blocks self-contained, and keep all
business logic in `inc/`.*
