#!/bin/bash

# Script to import AI tools into WordPress using WP-CLI
# This script reads the JSON file and creates WordPress posts

echo "Starting AI Tools import..."

# Copy JSON file to container
docker cp ai-tools.json wordpress_app:/tmp/ai-tools.json

# Create import script inside container
docker exec wordpress_app bash -c 'cat > /tmp/import-tools.php << "ENDOFSCRIPT"
<?php
// Read JSON file
$json = file_get_contents("/tmp/ai-tools.json");
$tools = json_decode($json, true);

if (!$tools) {
    echo "Error: Could not parse JSON file\n";
    exit(1);
}

echo "Found " . count($tools) . " tools to import\n";

// Register custom post type
$post_type = "ai_tool";
if (!post_type_exists($post_type)) {
    register_post_type($post_type, array(
        "public" => true,
        "show_ui" => true,
        "show_in_menu" => true,
        "menu_icon" => "dashicons-admin-tools",
        "supports" => array("title", "editor", "thumbnail", "custom-fields"),
        "has_archive" => true,
        "rewrite" => array("slug" => "ai-tools"),
        "labels" => array(
            "name" => "AI Tools",
            "singular_name" => "AI Tool"
        )
    ));
    echo "Created custom post type: $post_type\n";
}

// Register taxonomy
$taxonomy = "ai_tool_category";
if (!taxonomy_exists($taxonomy)) {
    register_taxonomy($taxonomy, $post_type, array(
        "hierarchical" => true,
        "show_ui" => true,
        "show_admin_column" => true,
        "rewrite" => array("slug" => "ai-tool-category"),
        "labels" => array(
            "name" => "Categories",
            "singular_name" => "Category"
        )
    ));
}

$imported = 0;
$skipped = 0;

foreach ($tools as $tool) {
    // Check if already exists
    $existing = get_posts(array(
        "post_type" => $post_type,
        "meta_key" => "ai_tool_id",
        "meta_value" => $tool["id"],
        "posts_per_page" => 1
    ));
    
    if (!empty($existing)) {
        echo "Skipping {$tool["name"]} (already exists)\n";
        $skipped++;
        continue;
    }
    
    // Build content
    $content = $tool["description"] . "\n\n";
    
    if (!empty($tool["features"])) {
        $content .= "<h3>Features</h3>\n<ul>\n";
        foreach ($tool["features"] as $feature) {
            $content .= "<li>" . esc_html($feature) . "</li>\n";
        }
        $content .= "</ul>\n\n";
    }
    
    if (!empty($tool["use_cases"])) {
        $content .= "<h3>Use Cases</h3>\n<ul>\n";
        foreach ($tool["use_cases"] as $use_case) {
            $content .= "<li>" . esc_html($use_case) . "</li>\n";
        }
        $content .= "</ul>\n\n";
    }
    
    // Create post
    $post_data = array(
        "post_title" => $tool["name"],
        "post_content" => $content,
        "post_status" => "publish",
        "post_type" => $post_type,
        "post_author" => 1
    );
    
    $post_id = wp_insert_post($post_data);
    
    if (is_wp_error($post_id)) {
        echo "Error importing {$tool["name"]}: " . $post_id->get_error_message() . "\n";
        continue;
    }
    
    // Add meta fields
    update_post_meta($post_id, "ai_tool_id", $tool["id"]);
    update_post_meta($post_id, "category", $tool["category"]);
    update_post_meta($post_id, "website", $tool["website"]);
    if (isset($tool["company"])) update_post_meta($post_id, "company", $tool["company"]);
    if (isset($tool["launched"])) update_post_meta($post_id, "launched", $tool["launched"]);
    if (isset($tool["api_available"])) update_post_meta($post_id, "api_available", $tool["api_available"] ? "Yes" : "No");
    if (isset($tool["platforms"])) update_post_meta($post_id, "platforms", implode(", ", $tool["platforms"]));
    if (isset($tool["integrations"])) update_post_meta($post_id, "integrations", implode(", ", $tool["integrations"]));
    if (isset($tool["pricing"])) update_post_meta($post_id, "pricing", json_encode($tool["pricing"]));
    if (isset($tool["features"])) update_post_meta($post_id, "features_json", json_encode($tool["features"]));
    if (isset($tool["use_cases"])) update_post_meta($post_id, "use_cases_json", json_encode($tool["use_cases"]));
    
    // Add category term
    if (!empty($tool["category"])) {
        wp_set_object_terms($post_id, $tool["category"], $taxonomy);
    }
    
    echo "Imported: {$tool["name"]} (ID: $post_id)\n";
    $imported++;
}

echo "\nImport complete! Imported: $imported, Skipped: $skipped\n";
ENDOFSCRIPT
'

# Run the import script
echo "Running import script..."
docker exec wordpress_app wp eval-file /tmp/import-tools.php --allow-root --path=/var/www/html

echo "Done!"
