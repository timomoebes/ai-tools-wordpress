<?php
// Script to populate tags and features taxonomies from existing AI tools
// Run with: wp eval-file populate-taxonomies.php

// Get all AI tools
$tools = get_posts(array(
    'post_type' => 'ai_tool',
    'posts_per_page' => -1,
    'post_status' => 'publish'
));

echo "Processing " . count($tools) . " AI tools...\n";

$tags_created = 0;
$features_created = 0;

foreach ($tools as $tool) {
    $post_id = $tool->ID;
    
    // Get features from meta
    $features_json = get_post_meta($post_id, 'features_json', true);
    if ($features_json) {
        $features = json_decode($features_json, true);
        if (is_array($features) && !empty($features)) {
            $feature_terms = array();
            foreach ($features as $feature) {
                // Extract key feature words (first few words of each feature)
                $feature_words = explode(' ', $feature);
                // Take first 2-3 words as tag
                $tag_name = implode(' ', array_slice($feature_words, 0, 3));
                $tag_name = trim($tag_name);
                
                // Clean up common prefixes
                $tag_name = preg_replace('/^(Advanced|AI-powered|Text-to|Image-to|Video-to|Voice|Real-time|Multi-language|High-quality|Commercial|Professional|Custom|Built-in|Integrated|Automatic|Manual|Free|Premium|Standard|Basic)\s+/i', '', $tag_name);
                
                if (strlen($tag_name) > 3 && strlen($tag_name) < 50) {
                    $term = wp_insert_term($tag_name, 'ai_tool_feature', array(
                        'description' => 'AI tools that offer ' . $tag_name . ' functionality.'
                    ));
                    
                    if (!is_wp_error($term)) {
                        $feature_terms[] = $tag_name;
                        $features_created++;
                    } elseif ($term->get_error_code() == 'term_exists') {
                        $feature_terms[] = $tag_name;
                    }
                }
            }
            
            if (!empty($feature_terms)) {
                wp_set_object_terms($post_id, $feature_terms, 'ai_tool_feature', true);
            }
        }
    }
    
    // Create tags from use cases and other metadata
    $use_cases_json = get_post_meta($post_id, 'use_cases_json', true);
    $category = get_post_meta($post_id, 'category', true);
    $platforms = get_post_meta($post_id, 'platforms', true);
    
    $tag_terms = array();
    
    // Add category as tag
    if ($category) {
        $tag_terms[] = $category;
    }
    
    // Add use cases as tags
    if ($use_cases_json) {
        $use_cases = json_decode($use_cases_json, true);
        if (is_array($use_cases)) {
            foreach ($use_cases as $use_case) {
                $tag_name = trim($use_case);
                if (strlen($tag_name) > 3 && strlen($tag_name) < 50) {
                    $term = wp_insert_term($tag_name, 'ai_tool_tag', array(
                        'description' => 'AI tools for ' . $tag_name . '.'
                    ));
                    
                    if (!is_wp_error($term)) {
                        $tag_terms[] = $tag_name;
                        $tags_created++;
                    } elseif ($term->get_error_code() == 'term_exists') {
                        $tag_terms[] = $tag_name;
                    }
                }
            }
        }
    }
    
    // Add platforms as tags
    if ($platforms) {
        $platform_list = explode(',', $platforms);
        foreach ($platform_list as $platform) {
            $platform = trim($platform);
            if (strlen($platform) > 2) {
                $term = wp_insert_term($platform, 'ai_tool_tag', array(
                    'description' => 'AI tools available on ' . $platform . '.'
                ));
                
                if (!is_wp_error($term)) {
                    $tag_terms[] = $platform;
                    $tags_created++;
                } elseif ($term->get_error_code() == 'term_exists') {
                    $tag_terms[] = $platform;
                }
            }
        }
    }
    
    if (!empty($tag_terms)) {
        wp_set_object_terms($post_id, $tag_terms, 'ai_tool_tag', true);
    }
    
    echo "Processed: " . $tool->post_title . "\n";
}

echo "\nTaxonomy population complete!\n";
echo "Tags created: $tags_created\n";
echo "Features created: $features_created\n";
