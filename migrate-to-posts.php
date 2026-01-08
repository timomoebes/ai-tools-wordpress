<?php
/**
 * Migration script to convert AI Tools from custom post type to regular posts
 * Run via WP-CLI: wp eval-file /tmp/migrate-to-posts.php
 */

echo "Starting migration of AI Tools to regular Posts...\n\n";

// Step 1: Get all ai_tool posts
$ai_tools = get_posts(array(
    'post_type' => 'ai_tool',
    'posts_per_page' => -1,
    'post_status' => 'any',
));

echo "Found " . count($ai_tools) . " AI Tools to migrate.\n\n";

// Step 2: Migrate categories from ai_tool_category to category
echo "=== Migrating Categories ===\n";
$ai_categories = get_terms(array(
    'taxonomy' => 'ai_tool_category',
    'hide_empty' => false,
));

$category_map = array(); // Map old term_id to new term_id

foreach ($ai_categories as $ai_cat) {
    // Check if category already exists
    $existing = get_term_by('name', $ai_cat->name, 'category');
    
    if ($existing) {
        $category_map[$ai_cat->term_id] = $existing->term_id;
        echo "  Category '{$ai_cat->name}' already exists (ID: {$existing->term_id})\n";
    } else {
        $new_term = wp_insert_term($ai_cat->name, 'category', array(
            'description' => $ai_cat->description,
            'slug' => $ai_cat->slug,
        ));
        
        if (!is_wp_error($new_term)) {
            $category_map[$ai_cat->term_id] = $new_term['term_id'];
            echo "  Created category '{$ai_cat->name}' (ID: {$new_term['term_id']})\n";
        } else {
            echo "  ERROR creating category '{$ai_cat->name}': {$new_term->get_error_message()}\n";
        }
    }
}

// Step 3: Migrate tags from ai_tool_tag to post_tag
echo "\n=== Migrating Tags ===\n";
$ai_tags = get_terms(array(
    'taxonomy' => 'ai_tool_tag',
    'hide_empty' => false,
));

$tag_map = array();

foreach ($ai_tags as $ai_tag) {
    $existing = get_term_by('name', $ai_tag->name, 'post_tag');
    
    if ($existing) {
        $tag_map[$ai_tag->term_id] = $existing->term_id;
        echo "  Tag '{$ai_tag->name}' already exists (ID: {$existing->term_id})\n";
    } else {
        $new_term = wp_insert_term($ai_tag->name, 'post_tag', array(
            'description' => $ai_tag->description,
            'slug' => $ai_tag->slug,
        ));
        
        if (!is_wp_error($new_term)) {
            $tag_map[$ai_tag->term_id] = $new_term['term_id'];
            echo "  Created tag '{$ai_tag->name}' (ID: {$new_term['term_id']})\n";
        } else {
            echo "  ERROR creating tag '{$ai_tag->name}': {$new_term->get_error_message()}\n";
        }
    }
}

// Step 4: Migrate features from ai_tool_feature to post_tag (with prefix)
echo "\n=== Migrating Features as Tags ===\n";
$ai_features = get_terms(array(
    'taxonomy' => 'ai_tool_feature',
    'hide_empty' => false,
));

$feature_map = array();

foreach ($ai_features as $ai_feature) {
    $existing = get_term_by('name', $ai_feature->name, 'post_tag');
    
    if ($existing) {
        $feature_map[$ai_feature->term_id] = $existing->term_id;
        echo "  Feature '{$ai_feature->name}' already exists as tag (ID: {$existing->term_id})\n";
    } else {
        $new_term = wp_insert_term($ai_feature->name, 'post_tag', array(
            'description' => $ai_feature->description,
            'slug' => $ai_feature->slug,
        ));
        
        if (!is_wp_error($new_term)) {
            $feature_map[$ai_feature->term_id] = $new_term['term_id'];
            echo "  Created feature as tag '{$ai_feature->name}' (ID: {$new_term['term_id']})\n";
        } else {
            echo "  ERROR creating feature '{$ai_feature->name}': {$new_term->get_error_message()}\n";
        }
    }
}

// Step 5: Convert each ai_tool post to regular post
echo "\n=== Converting Posts ===\n";
$migrated = 0;
$errors = 0;

foreach ($ai_tools as $tool) {
    echo "  Converting '{$tool->post_title}'... ";
    
    // Get current taxonomy terms
    $old_categories = wp_get_object_terms($tool->ID, 'ai_tool_category', array('fields' => 'ids'));
    $old_tags = wp_get_object_terms($tool->ID, 'ai_tool_tag', array('fields' => 'ids'));
    $old_features = wp_get_object_terms($tool->ID, 'ai_tool_feature', array('fields' => 'ids'));
    
    // Change post type to 'post'
    $result = wp_update_post(array(
        'ID' => $tool->ID,
        'post_type' => 'post',
    ), true);
    
    if (is_wp_error($result)) {
        echo "ERROR: {$result->get_error_message()}\n";
        $errors++;
        continue;
    }
    
    // Assign new categories
    $new_cat_ids = array();
    foreach ($old_categories as $old_cat_id) {
        if (isset($category_map[$old_cat_id])) {
            $new_cat_ids[] = $category_map[$old_cat_id];
        }
    }
    if (!empty($new_cat_ids)) {
        wp_set_post_categories($tool->ID, $new_cat_ids);
    }
    
    // Assign new tags (combining old tags and features)
    $new_tag_ids = array();
    foreach ($old_tags as $old_tag_id) {
        if (isset($tag_map[$old_tag_id])) {
            $new_tag_ids[] = $tag_map[$old_tag_id];
        }
    }
    foreach ($old_features as $old_feature_id) {
        if (isset($feature_map[$old_feature_id])) {
            $new_tag_ids[] = $feature_map[$old_feature_id];
        }
    }
    if (!empty($new_tag_ids)) {
        wp_set_post_tags($tool->ID, $new_tag_ids);
    }
    
    echo "OK\n";
    $migrated++;
}

echo "\n=== Migration Complete ===\n";
echo "Successfully migrated: $migrated posts\n";
echo "Errors: $errors posts\n";

// Step 6: Clean up old taxonomies
echo "\n=== Cleaning Up ===\n";
echo "Note: Old custom taxonomies (ai_tool_category, ai_tool_tag, ai_tool_feature) still exist.\n";
echo "They will be removed when you update the plugin.\n";

echo "\nDone! All AI Tools are now regular WordPress Posts.\n";
