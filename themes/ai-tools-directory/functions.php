<?php
/**
 * AI Tools Directory Theme Functions
 */

// Theme Setup
function ai_tools_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => 'Primary Menu',
        'footer' => 'Footer Menu',
    ));
}
add_action('after_setup_theme', 'ai_tools_theme_setup');

// Enqueue styles and scripts
function ai_tools_enqueue_assets() {
    wp_enqueue_style('ai-tools-style', get_stylesheet_uri(), array(), '2.0');
}
add_action('wp_enqueue_scripts', 'ai_tools_enqueue_assets');

// Custom excerpt length
function ai_tools_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'ai_tools_excerpt_length');

// Remove excerpt more
function ai_tools_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'ai_tools_excerpt_more');

// Add custom body classes
function ai_tools_body_classes($classes) {
    $classes[] = 'antialiased';
    return $classes;
}
add_filter('body_class', 'ai_tools_body_classes');

// Customize search form
function ai_tools_search_form($form) {
    $form = '<form role="search" method="get" class="search-form" action="' . home_url('/') . '">
        <div class="relative glass rounded-2xl flex items-center p-2">
            <span class="material-symbols-rounded ml-4 text-slate-400">search</span>
            <input type="search" class="w-full bg-transparent border-none focus:ring-0 text-lg px-4 py-3 placeholder:text-slate-500" placeholder="Search AI tools..." value="' . get_search_query() . '" name="s">
            <button type="submit" class="bg-primary hover:bg-primary/90 text-white px-8 py-3 rounded-xl font-bold transition-all shadow-lg shadow-primary/30">
                Search
            </button>
        </div>
    </form>';
    return $form;
}
add_filter('get_search_form', 'ai_tools_search_form');

// Disable Gutenberg for cleaner output
function ai_tools_disable_gutenberg_css() {
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('wc-blocks-style');
}
add_action('wp_enqueue_scripts', 'ai_tools_disable_gutenberg_css', 100);

// Add async/defer to scripts
function ai_tools_script_loader_tag($tag, $handle, $src) {
    if (strpos($handle, 'ai-tools') !== false) {
        return str_replace(' src', ' defer src', $tag);
    }
    return $tag;
}
add_filter('script_loader_tag', 'ai_tools_script_loader_tag', 10, 3);
