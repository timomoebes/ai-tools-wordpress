<?php get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); 
    $category = get_the_category();
    $cat_name = $category ? $category[0]->name : 'AI Tool';
    
    // Get meta data
    $website = get_post_meta(get_the_ID(), 'website', true);
    $company = get_post_meta(get_the_ID(), 'company', true);
    $launched = get_post_meta(get_the_ID(), 'launched', true);
    $platforms = get_post_meta(get_the_ID(), 'platforms', true);
    $api_available = get_post_meta(get_the_ID(), 'api_available', true);
    $pricing = get_post_meta(get_the_ID(), 'pricing', true);
    $features = get_post_meta(get_the_ID(), 'features', true);
    $use_cases = get_post_meta(get_the_ID(), 'use_cases', true);
    $integrations = get_post_meta(get_the_ID(), 'integrations', true);
    
    // Parse JSON if needed
    if (is_string($pricing)) $pricing = json_decode($pricing, true);
    if (is_string($features)) $features = json_decode($features, true);
    if (is_string($use_cases)) $use_cases = json_decode($use_cases, true);
    if (is_string($integrations)) $integrations = json_decode($integrations, true);
?>

<main class="max-w-7xl mx-auto px-4 md:px-6 py-8 md:py-12">
    
    <!-- Breadcrumb -->
    <nav class="mb-6 md:mb-8">
        <ol class="flex items-center gap-2 text-sm text-slate-400">
            <li><a href="<?php echo home_url(); ?>" class="hover:text-white transition-colors">Home</a></li>
            <li><span class="material-symbols-rounded text-xs">chevron_right</span></li>
            <?php if ($category) : ?>
            <li><a href="<?php echo get_category_link($category[0]->term_id); ?>" class="hover:text-white transition-colors"><?php echo esc_html($cat_name); ?></a></li>
            <li><span class="material-symbols-rounded text-xs">chevron_right</span></li>
            <?php endif; ?>
            <li class="text-white"><?php the_title(); ?></li>
        </ol>
    </nav>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8">
        
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6 md:space-y-8">
            
            <!-- Hero Card -->
            <div class="glass-card rounded-3xl p-6 md:p-8 relative overflow-hidden">
                <div class="absolute -right-20 -top-20 w-64 h-64 bg-primary/10 rounded-full blur-3xl"></div>
                
                <div class="relative z-10">
                    <!-- Header -->
                    <div class="flex flex-col sm:flex-row sm:items-start gap-4 sm:gap-6 mb-6">
                        <div class="w-16 h-16 md:w-20 md:h-20 bg-gradient-to-br from-primary to-accent-indigo rounded-2xl flex items-center justify-center shadow-lg shadow-primary/20 flex-shrink-0">
                            <span class="material-symbols-rounded text-white text-3xl md:text-4xl">smart_toy</span>
                        </div>
                        <div class="flex-grow">
                            <div class="flex flex-wrap items-center gap-3 mb-2">
                                <h1 class="text-2xl md:text-4xl font-extrabold"><?php the_title(); ?></h1>
                                <span class="bg-primary/20 text-primary text-xs font-bold px-3 py-1 rounded-full"><?php echo esc_html($cat_name); ?></span>
                            </div>
                            <?php if ($company) : ?>
                            <p class="text-slate-400">by <span class="text-white"><?php echo esc_html($company); ?></span></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Description -->
                    <div class="prose prose-invert prose-slate max-w-none mb-6">
                        <?php the_content(); ?>
                    </div>
                    
                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        <?php if ($website) : ?>
                        <a href="<?php echo esc_url($website); ?>" target="_blank" rel="noopener" class="flex-1 bg-primary py-3 px-6 rounded-xl font-bold flex items-center justify-center gap-2 hover:bg-primary/90 transition-colors">
                            Visit Website
                            <span class="material-symbols-rounded text-sm">open_in_new</span>
                        </a>
                        <?php endif; ?>
                        <button class="flex-1 glass py-3 px-6 rounded-xl font-bold flex items-center justify-center gap-2 hover:bg-white/10 transition-colors">
                            <span class="material-symbols-rounded text-sm">bookmark</span>
                            Save Tool
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Features Section -->
            <?php if (!empty($features) && is_array($features)) : ?>
            <div class="glass-card rounded-3xl p-6 md:p-8">
                <h2 class="text-xl md:text-2xl font-bold mb-6 flex items-center gap-2">
                    <span class="material-symbols-rounded text-primary">star</span>
                    Key Features
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 md:gap-4">
                    <?php foreach ($features as $feature) : ?>
                    <div class="flex items-start gap-3 p-3 md:p-4 bg-white/5 rounded-xl">
                        <span class="material-symbols-rounded text-primary mt-0.5">check_circle</span>
                        <span class="text-sm"><?php echo esc_html($feature); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Use Cases Section -->
            <?php if (!empty($use_cases) && is_array($use_cases)) : ?>
            <div class="glass-card rounded-3xl p-6 md:p-8">
                <h2 class="text-xl md:text-2xl font-bold mb-6 flex items-center gap-2">
                    <span class="material-symbols-rounded text-accent-cyan">lightbulb</span>
                    Use Cases
                </h2>
                <div class="flex flex-wrap gap-2 md:gap-3">
                    <?php foreach ($use_cases as $use_case) : ?>
                    <span class="px-4 py-2 bg-accent-cyan/10 text-accent-cyan rounded-full text-sm font-medium border border-accent-cyan/20">
                        <?php echo esc_html($use_case); ?>
                    </span>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Pricing Section -->
            <?php if (!empty($pricing) && is_array($pricing)) : ?>
            <div class="glass-card rounded-3xl p-6 md:p-8">
                <h2 class="text-xl md:text-2xl font-bold mb-6 flex items-center gap-2">
                    <span class="material-symbols-rounded text-accent-emerald">payments</span>
                    Pricing Plans
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 md:gap-6">
                    <?php 
                    $plan_colors = array('glow-cyan', 'glow-purple', 'glow-orange', 'glow-pink');
                    $p = 0;
                    foreach ($pricing as $plan_name => $plan_data) : 
                        if (!is_array($plan_data)) continue;
                    ?>
                    <div class="glass-card <?php echo $plan_colors[$p % count($plan_colors)]; ?> rounded-2xl p-5 md:p-6">
                        <h3 class="text-lg font-bold capitalize mb-2"><?php echo esc_html($plan_name); ?></h3>
                        <?php if (isset($plan_data['price'])) : ?>
                        <p class="text-2xl font-extrabold text-primary mb-4"><?php echo esc_html($plan_data['price']); ?></p>
                        <?php endif; ?>
                        <?php if (isset($plan_data['features']) && is_array($plan_data['features'])) : ?>
                        <ul class="space-y-2">
                            <?php foreach ($plan_data['features'] as $feature) : ?>
                            <li class="flex items-start gap-2 text-sm text-slate-400">
                                <span class="material-symbols-rounded text-xs text-primary mt-1">check</span>
                                <?php echo esc_html($feature); ?>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <?php endif; ?>
                    </div>
                    <?php 
                        $p++;
                    endforeach; 
                    ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            
            <!-- Quick Info Card -->
            <div class="glass-card rounded-3xl p-6">
                <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                    <span class="material-symbols-rounded text-primary">info</span>
                    Quick Info
                </h3>
                <ul class="space-y-4">
                    <?php if ($launched) : ?>
                    <li class="flex items-center justify-between">
                        <span class="text-slate-400 text-sm">Launched</span>
                        <span class="font-semibold"><?php echo esc_html($launched); ?></span>
                    </li>
                    <?php endif; ?>
                    <?php if ($company) : ?>
                    <li class="flex items-center justify-between">
                        <span class="text-slate-400 text-sm">Company</span>
                        <span class="font-semibold"><?php echo esc_html($company); ?></span>
                    </li>
                    <?php endif; ?>
                    <li class="flex items-center justify-between">
                        <span class="text-slate-400 text-sm">Category</span>
                        <a href="<?php echo $category ? get_category_link($category[0]->term_id) : '#'; ?>" class="font-semibold text-primary hover:underline"><?php echo esc_html($cat_name); ?></a>
                    </li>
                    <li class="flex items-center justify-between">
                        <span class="text-slate-400 text-sm">API Available</span>
                        <span class="font-semibold <?php echo $api_available === '1' || $api_available === 'true' ? 'text-green-400' : 'text-red-400'; ?>">
                            <?php echo $api_available === '1' || $api_available === 'true' ? 'Yes' : 'No'; ?>
                        </span>
                    </li>
                </ul>
            </div>
            
            <!-- Platforms -->
            <?php if ($platforms) : 
                $platforms_array = is_array($platforms) ? $platforms : explode(',', $platforms);
            ?>
            <div class="glass-card rounded-3xl p-6">
                <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                    <span class="material-symbols-rounded text-accent-indigo">devices</span>
                    Platforms
                </h3>
                <div class="flex flex-wrap gap-2">
                    <?php foreach ($platforms_array as $platform) : ?>
                    <span class="px-3 py-1.5 bg-accent-indigo/10 text-accent-indigo rounded-lg text-sm font-medium border border-accent-indigo/20">
                        <?php echo esc_html(trim($platform)); ?>
                    </span>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Integrations -->
            <?php if (!empty($integrations) && is_array($integrations)) : ?>
            <div class="glass-card rounded-3xl p-6">
                <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                    <span class="material-symbols-rounded text-accent-orange">extension</span>
                    Integrations
                </h3>
                <div class="flex flex-wrap gap-2">
                    <?php foreach ($integrations as $integration) : ?>
                    <span class="px-3 py-1.5 bg-accent-orange/10 text-accent-orange rounded-lg text-sm font-medium border border-accent-orange/20">
                        <?php echo esc_html($integration); ?>
                    </span>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Tags -->
            <?php 
            $tags = get_the_tags();
            if ($tags) : 
            ?>
            <div class="glass-card rounded-3xl p-6">
                <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                    <span class="material-symbols-rounded text-accent-pink">sell</span>
                    Tags
                </h3>
                <div class="flex flex-wrap gap-2">
                    <?php foreach (array_slice($tags, 0, 10) as $tag) : ?>
                    <a href="<?php echo get_tag_link($tag->term_id); ?>" class="px-3 py-1.5 bg-white/5 hover:bg-white/10 rounded-lg text-sm text-slate-400 hover:text-white transition-colors">
                        #<?php echo esc_html($tag->name); ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Related Tools -->
    <?php
    $related_args = array(
        'post_type' => 'post',
        'posts_per_page' => 4,
        'post__not_in' => array(get_the_ID()),
        'category__in' => $category ? array($category[0]->term_id) : array(),
    );
    $related_query = new WP_Query($related_args);
    
    if ($related_query->have_posts()) :
    ?>
    <section class="mt-12 md:mt-16">
        <div class="flex items-center gap-2 mb-6 md:mb-8">
            <span class="material-symbols-rounded text-primary">apps</span>
            <h2 class="text-xl md:text-2xl font-bold">Similar Tools</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
            <?php 
            $glow_classes = array('glow-cyan', 'glow-pink', 'glow-orange', 'glow-indigo');
            $r = 0;
            while ($related_query->have_posts()) : $related_query->the_post();
                $rel_category = get_the_category();
                $rel_cat_name = $rel_category ? $rel_category[0]->name : 'AI Tool';
            ?>
            <a href="<?php the_permalink(); ?>" class="glass-card <?php echo $glow_classes[$r % count($glow_classes)]; ?> rounded-3xl p-5 group hover:-translate-y-2 transition-all duration-300 block">
                <div class="flex justify-between items-start mb-4">
                    <div class="bg-white/10 p-2 rounded-xl border border-white/5">
                        <span class="material-symbols-rounded text-2xl">smart_toy</span>
                    </div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider"><?php echo esc_html($rel_cat_name); ?></span>
                </div>
                <h3 class="text-lg font-bold mb-2"><?php the_title(); ?></h3>
                <p class="text-xs text-slate-400 line-clamp-2"><?php echo wp_trim_words(get_the_excerpt(), 12); ?></p>
            </a>
            <?php 
                $r++;
            endwhile;
            wp_reset_postdata();
            ?>
        </div>
    </section>
    <?php endif; ?>
    
</main>

<?php endwhile; endif; ?>

<?php get_footer(); ?>
