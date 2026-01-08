<?php
/**
 * WordPress CLI script to import AI tools from JSON
 * Run with: wp eval-file import-ai-tools.php
 */

// Load WordPress
require_once __DIR__ . '/wp-load.php';

// Read JSON file
$json_file = __DIR__ . '/ai-tools.json';
if (!file_exists($json_file)) {
    WP_CLI::error("JSON file not found: $json_file");
    exit(1);
}

$json_content = file_get_contents($json_file);
$tools = json_decode($json_content, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    WP_CLI::error("Error parsing JSON: " . json_last_error_msg());
    exit(1);
}

WP_CLI::log("Found " . count($tools) . " AI tools to import");

// Create custom post type if it doesn't exist
$post_type = 'ai_tool';
if (!post_type_exists($post_type)) {
    register_post_type($post_type, array(
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-admin-tools',
        'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'has_archive' => true,
        'rewrite' => array('slug' => 'ai-tools'),
        'labels' => array(
            'name' => 'AI Tools',
            'singular_name' => 'AI Tool',
            'add_new' => 'Add New',
            'add_new_item' => 'Add New AI Tool',
            'edit_item' => 'Edit AI Tool',
            'new_item' => 'New AI Tool',
            'view_item' => 'View AI Tool',
            'search_items' => 'Search AI Tools',
            'not_found' => 'No AI tools found',
            'not_found_in_trash' => 'No AI tools found in trash'
        )
    ));
    WP_CLI::log("Created custom post type: $post_type");
}

$imported = 0;
$skipped = 0;

foreach ($tools as $tool) {
    // Check if tool already exists
    $existing = get_posts(array(
        'post_type' => $post_type,
        'meta_key' => 'ai_tool_id',
        'meta_value' => $tool['id'],
        'posts_per_page' => 1
    ));
    
    if (!empty($existing)) {
        WP_CLI::log("Skipping {$tool['name']} (already exists)");
        $skipped++;
        continue;
    }
    
    // Prepare post content
    $content = $tool['description'] . "\n\n";
    
    if (!empty($tool['features'])) {
        $content .= "<h3>Features</h3>\n<ul>\n";
        foreach ($tool['features'] as $feature) {
            $content .= "<li>" . esc_html($feature) . "</li>\n";
        }
        $content .= "</ul>\n\n";
    }
    
    if (!empty($tool['use_cases'])) {
        $content .= "<h3>Use Cases</h3>\n<ul>\n";
        foreach ($tool['use_cases'] as $use_case) {
            $content .= "<li>" . esc_html($use_case) . "</li>\n";
        }
        $content .= "</ul>\n\n";
    }
    
    // Create post
    $post_data = array(
        'post_title' => $tool['name'],
        'post_content' => $content,
        'post_status' => 'publish',
        'post_type' => $post_type,
        'post_author' => 1,
        'meta_input' => array(
            'ai_tool_id' => $tool['id'],
            'category' => $tool['category'],
            'website' => $tool['website'],
            'company' => isset($tool['company']) ? $tool['company'] : '',
            'launched' => isset($tool['launched']) ? $tool['launched'] : '',
            'api_available' => isset($tool['api_available']) ? ($tool['api_available'] ? 'Yes' : 'No') : 'Unknown',
            'platforms' => isset($tool['platforms']) ? implode(', ', $tool['platforms']) : '',
            'integrations' => isset($tool['integrations']) ? implode(', ', $tool['integrations']) : '',
            'pricing_json' => json_encode($tool['pricing']),
            'features_json' => json_encode($tool['features']),
            'use_cases_json' => json_encode($tool['use_cases'])
        )
    );
    
    $post_id = wp_insert_post($post_data);
    
    if (is_wp_error($post_id)) {
        WP_CLI::warning("Failed to import {$tool['name']}: " . $post_id->get_error_message());
        continue;
    }
    
    // Add category as taxonomy term
    if (!empty($tool['category'])) {
        $taxonomy = 'ai_tool_category';
        if (!taxonomy_exists($taxonomy)) {
            register_taxonomy($taxonomy, $post_type, array(
                'hierarchical' => true,
                'show_ui' => true,
                'show_admin_column' => true,
                'rewrite' => array('slug' => 'ai-tool-category'),
                'labels' => array(
                    'name' => 'Categories',
                    'singular_name' => 'Category'
                )
            ));
        }
        wp_set_object_terms($post_id, $tool['category'], $taxonomy);
    }
    
    WP_CLI::log("Imported: {$tool['name']} (ID: $post_id)");
    $imported++;
}

WP_CLI::success("Import complete! Imported: $imported, Skipped: $skipped");
