<?php
/**
 * Plugin Name: AI Tools Directory
 * Description: SEO enhancements for AI Tools directory posts
 * Version: 2.0
 * Author: AI Tools Directory
 */

// No custom post type needed - AI Tools are now regular posts!
// Categories, Tags are now using WordPress defaults

// Add SEO Meta Tags to Head for AI Tool posts
function ai_tools_seo_meta_tags() {
    // Single Post Page (AI Tool)
    if (is_singular('post')) {
        global $post;
        $tool_name = get_the_title();
        $description = wp_strip_all_tags(get_the_excerpt());
        if (empty($description)) {
            $description = wp_trim_words(get_the_content(), 30);
        }
        $category = get_post_meta($post->ID, 'category', true);
        $website = get_post_meta($post->ID, 'website', true);
        
        // Only add meta if this is an AI tool post (has category meta)
        if (!empty($category)) {
            $meta_title = $tool_name . ' - Best AI Tool for ' . $category . ' | AI Tools Directory';
            $meta_description = $description . ' Explore ' . $tool_name . ' and discover the best ' . $category . ' AI tools.';
            if (!empty($website)) {
                $meta_description .= ' Visit ' . $website . ' to get started.';
            }
            
            echo '<meta name="description" content="' . esc_attr($meta_description) . '">' . "\n";
            echo '<meta property="og:title" content="' . esc_attr($meta_title) . '">' . "\n";
            echo '<meta property="og:description" content="' . esc_attr($meta_description) . '">' . "\n";
            echo '<meta property="og:type" content="article">' . "\n";
            echo '<meta name="twitter:card" content="summary">' . "\n";
            echo '<meta name="twitter:title" content="' . esc_attr($meta_title) . '">' . "\n";
            echo '<meta name="twitter:description" content="' . esc_attr($meta_description) . '">' . "\n";
        }
    }
    
    // Category Archive Page
    if (is_category()) {
        $term = get_queried_object();
        $term_name = $term->name;
        $term_description = $term->description;
        $tool_count = $term->count;
        
        $meta_title = 'Best ' . $term_name . ' AI Tools - ' . $tool_count . ' Tools Reviewed | AI Tools Directory';
        $meta_description = 'Discover the best ' . $term_name . ' AI tools. Browse ' . $tool_count . ' curated ' . $term_name . ' tools with reviews, pricing, and features. ' . $term_description;
        
        echo '<meta name="description" content="' . esc_attr($meta_description) . '">' . "\n";
        echo '<meta property="og:title" content="' . esc_attr($meta_title) . '">' . "\n";
        echo '<meta property="og:description" content="' . esc_attr($meta_description) . '">' . "\n";
        echo '<meta property="og:type" content="website">' . "\n";
        echo '<meta name="twitter:card" content="summary">' . "\n";
        echo '<meta name="twitter:title" content="' . esc_attr($meta_title) . '">' . "\n";
        echo '<meta name="twitter:description" content="' . esc_attr($meta_description) . '">' . "\n";
    }
    
    // Tag Archive Page
    if (is_tag()) {
        $term = get_queried_object();
        $term_name = $term->name;
        $term_description = $term->description;
        $tool_count = $term->count;
        
        $meta_title = $term_name . ' AI Tools - ' . $tool_count . ' Tools | AI Tools Directory';
        $meta_description = 'Find AI tools tagged with ' . $term_name . '. Browse ' . $tool_count . ' tools. ' . $term_description;
        
        echo '<meta name="description" content="' . esc_attr($meta_description) . '">' . "\n";
        echo '<meta property="og:title" content="' . esc_attr($meta_title) . '">' . "\n";
        echo '<meta property="og:description" content="' . esc_attr($meta_description) . '">' . "\n";
        echo '<meta property="og:type" content="website">' . "\n";
        echo '<meta name="twitter:card" content="summary">' . "\n";
        echo '<meta name="twitter:title" content="' . esc_attr($meta_title) . '">' . "\n";
        echo '<meta name="twitter:description" content="' . esc_attr($meta_description) . '">' . "\n";
    }
    
    // Home/Blog Page
    if (is_home() || is_front_page()) {
        $meta_title = 'AI Tools Directory - Discover the Best AI Tools in 2025';
        $meta_description = 'Browse our comprehensive directory of AI tools. Find the best AI tools for image generation, text generation, video creation, music generation, and more. Compare features, pricing, and reviews.';
        
        echo '<meta name="description" content="' . esc_attr($meta_description) . '">' . "\n";
        echo '<meta property="og:title" content="' . esc_attr($meta_title) . '">' . "\n";
        echo '<meta property="og:description" content="' . esc_attr($meta_description) . '">' . "\n";
        echo '<meta property="og:type" content="website">' . "\n";
        echo '<meta name="twitter:card" content="summary">' . "\n";
        echo '<meta name="twitter:title" content="' . esc_attr($meta_title) . '">' . "\n";
        echo '<meta name="twitter:description" content="' . esc_attr($meta_description) . '">' . "\n";
    }
}
add_action('wp_head', 'ai_tools_seo_meta_tags');

// Modify Document Title for SEO
function ai_tools_document_title_parts($title_parts) {
    // Single Post Page
    if (is_singular('post')) {
        global $post;
        $category = get_post_meta($post->ID, 'category', true);
        if (!empty($category)) {
            $tool_name = get_the_title();
            $title_parts['title'] = $tool_name . ' - Best AI Tool for ' . $category;
            $title_parts['site'] = 'AI Tools Directory';
        }
        return $title_parts;
    }
    
    // Category Archive Page
    if (is_category()) {
        $term = get_queried_object();
        $tool_count = $term->count;
        $title_parts['title'] = 'Best ' . $term->name . ' AI Tools - ' . $tool_count . ' Tools Reviewed';
        $title_parts['site'] = 'AI Tools Directory';
        return $title_parts;
    }
    
    // Tag Archive Page
    if (is_tag()) {
        $term = get_queried_object();
        $tool_count = $term->count;
        $title_parts['title'] = $term->name . ' AI Tools - ' . $tool_count . ' Tools';
        $title_parts['site'] = 'AI Tools Directory';
        return $title_parts;
    }
    
    // Home/Blog Page
    if (is_home() || is_front_page()) {
        $title_parts['title'] = 'AI Tools Directory - Discover the Best AI Tools in 2025';
        $title_parts['site'] = '';
        return $title_parts;
    }
    
    return $title_parts;
}
add_filter('document_title_parts', 'ai_tools_document_title_parts', 10, 1);

// Add structured data (Schema.org) for SEO
function ai_tools_structured_data() {
    if (is_singular('post')) {
        global $post;
        $category = get_post_meta($post->ID, 'category', true);
        
        // Only add schema if this is an AI tool post
        if (!empty($category)) {
            $tool_name = get_the_title();
            $description = wp_strip_all_tags(get_the_excerpt());
            if (empty($description)) {
                $description = wp_trim_words(get_the_content(), 30);
            }
            $website = get_post_meta($post->ID, 'website', true);
            
            $schema = array(
                '@context' => 'https://schema.org',
                '@type' => 'SoftwareApplication',
                'name' => $tool_name,
                'description' => $description,
                'applicationCategory' => $category,
                'url' => $website,
                'operatingSystem' => get_post_meta($post->ID, 'platforms', true),
            );
            
            echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
        }
    }
    
    if (is_category()) {
        $term = get_queried_object();
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => 'Best ' . $term->name . ' AI Tools',
            'description' => $term->description,
        );
        
        echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
    }
}
add_action('wp_head', 'ai_tools_structured_data');
