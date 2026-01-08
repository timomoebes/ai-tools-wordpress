<?php get_header(); ?>

<main class="max-w-7xl mx-auto px-4 md:px-6 py-8 md:py-12">
    
    <!-- Header -->
    <header class="mb-8 md:mb-12">
        <?php if (is_category()) : 
            $cat = get_queried_object();
        ?>
        <div class="flex items-center gap-2 text-primary mb-4">
            <span class="material-symbols-rounded">category</span>
            <span class="text-sm font-bold uppercase tracking-wider">Category</span>
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold mb-4">
            <span class="gradient-text"><?php echo esc_html($cat->name); ?></span> AI Tools
        </h1>
        <?php if ($cat->description) : ?>
        <p class="text-slate-400 text-lg max-w-2xl"><?php echo esc_html($cat->description); ?></p>
        <?php else : ?>
        <p class="text-slate-400 text-lg max-w-2xl">
            Discover the best <?php echo esc_html(strtolower($cat->name)); ?> AI tools. Browse <?php echo $cat->count; ?> curated tools with reviews, pricing, and features.
        </p>
        <?php endif; ?>
        
        <?php elseif (is_tag()) : 
            $tag = get_queried_object();
        ?>
        <div class="flex items-center gap-2 text-accent-pink mb-4">
            <span class="material-symbols-rounded">sell</span>
            <span class="text-sm font-bold uppercase tracking-wider">Tag</span>
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold mb-4">
            #<span class="gradient-text"><?php echo esc_html($tag->name); ?></span>
        </h1>
        <p class="text-slate-400 text-lg max-w-2xl">
            <?php echo $tag->count; ?> AI tools tagged with "<?php echo esc_html($tag->name); ?>"
        </p>
        
        <?php elseif (is_search()) : ?>
        <div class="flex items-center gap-2 text-primary mb-4">
            <span class="material-symbols-rounded">search</span>
            <span class="text-sm font-bold uppercase tracking-wider">Search Results</span>
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold mb-4">
            Results for "<span class="text-primary"><?php echo get_search_query(); ?></span>"
        </h1>
        <p class="text-slate-400 text-lg">
            Found <?php echo $wp_query->found_posts; ?> tools matching your search.
        </p>
        
        <?php else : ?>
        <div class="flex items-center gap-2 text-primary mb-4">
            <span class="material-symbols-rounded">apps</span>
            <span class="text-sm font-bold uppercase tracking-wider">All Tools</span>
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold mb-4">
            <span class="gradient-text">AI Tools</span> Directory
        </h1>
        <p class="text-slate-400 text-lg max-w-2xl">
            Browse our complete collection of <?php echo wp_count_posts('post')->publish; ?> AI tools across all categories.
        </p>
        <?php endif; ?>
    </header>
    
    <!-- Filter Bar -->
    <div class="glass-card rounded-2xl p-4 mb-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-sm text-slate-400">Sort by:</span>
            <button class="px-4 py-2 bg-primary text-white rounded-xl text-sm font-semibold">Latest</button>
            <button class="px-4 py-2 hover:bg-white/10 rounded-xl text-sm font-medium text-slate-400 hover:text-white transition-colors">Popular</button>
            <button class="px-4 py-2 hover:bg-white/10 rounded-xl text-sm font-medium text-slate-400 hover:text-white transition-colors">A-Z</button>
        </div>
        <div class="text-sm text-slate-400">
            Showing <?php echo $wp_query->post_count; ?> of <?php echo $wp_query->found_posts; ?> tools
        </div>
    </div>
    
    <!-- Tools Grid -->
    <?php if (have_posts()) : ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 mb-12">
        <?php 
        $glow_classes = array('glow-cyan', 'glow-pink', 'glow-orange', 'glow-indigo', 'glow-emerald', 'glow-purple');
        $accent_colors = array('accent-cyan', 'accent-pink', 'accent-orange', 'accent-indigo', 'accent-emerald', 'accent-purple');
        $i = 0;
        
        while (have_posts()) : the_post();
            $category = get_the_category();
            $cat_name = $category ? $category[0]->name : 'AI Tool';
            $glow = $glow_classes[$i % count($glow_classes)];
            $accent = $accent_colors[$i % count($accent_colors)];
            $website = get_post_meta(get_the_ID(), 'website', true);
        ?>
        <a href="<?php the_permalink(); ?>" class="glass-card <?php echo $glow; ?> rounded-3xl p-5 md:p-6 group hover:-translate-y-2 transition-all duration-300 block">
            <!-- Header -->
            <div class="flex justify-between items-start mb-4">
                <div class="bg-white/10 p-3 rounded-2xl border border-white/5">
                    <span class="material-symbols-rounded text-2xl md:text-3xl text-<?php echo $accent; ?>">smart_toy</span>
                </div>
                <span class="bg-<?php echo $accent; ?>/20 text-<?php echo $accent; ?> text-[10px] font-bold px-2 py-1 rounded-full border border-<?php echo $accent; ?>/30 uppercase">
                    <?php echo esc_html($cat_name); ?>
                </span>
            </div>
            
            <!-- Content -->
            <h3 class="text-lg md:text-xl font-bold mb-2 group-hover:text-primary transition-colors"><?php the_title(); ?></h3>
            <p class="text-slate-400 text-sm mb-4 line-clamp-2"><?php echo wp_trim_words(get_the_excerpt(), 18); ?></p>
            
            <!-- Footer -->
            <div class="flex items-center justify-between text-xs text-slate-500">
                <span class="flex items-center gap-1">
                    <span class="material-symbols-rounded text-xs">schedule</span>
                    <?php echo get_the_date('M j, Y'); ?>
                </span>
                <span class="material-symbols-rounded text-sm opacity-0 group-hover:opacity-100 transition-opacity text-primary">arrow_forward</span>
            </div>
        </a>
        <?php 
            $i++;
        endwhile; 
        ?>
    </div>
    
    <!-- Pagination -->
    <nav class="flex justify-center">
        <div class="glass-card rounded-2xl p-2 flex items-center gap-1">
            <?php
            $pagination = paginate_links(array(
                'type' => 'array',
                'prev_text' => '<span class="material-symbols-rounded">chevron_left</span>',
                'next_text' => '<span class="material-symbols-rounded">chevron_right</span>',
            ));
            
            if ($pagination) :
                foreach ($pagination as $link) :
                    $is_current = strpos($link, 'current') !== false;
                    $classes = $is_current 
                        ? 'px-4 py-2 bg-primary text-white rounded-xl font-semibold' 
                        : 'px-4 py-2 hover:bg-white/10 rounded-xl transition-colors';
                    echo str_replace(
                        array('page-numbers', 'current'),
                        array($classes, ''),
                        $link
                    );
                endforeach;
            endif;
            ?>
        </div>
    </nav>
    
    <?php else : ?>
    
    <!-- No Results -->
    <div class="text-center py-16">
        <div class="w-24 h-24 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="material-symbols-rounded text-5xl text-slate-600">search_off</span>
        </div>
        <h2 class="text-2xl font-bold mb-2">No tools found</h2>
        <p class="text-slate-400 mb-8">Try adjusting your search or browse our categories.</p>
        <a href="<?php echo home_url(); ?>" class="inline-flex items-center gap-2 bg-primary px-6 py-3 rounded-xl font-bold hover:bg-primary/90 transition-colors">
            <span class="material-symbols-rounded">home</span>
            Back to Home
        </a>
    </div>
    
    <?php endif; ?>
    
</main>

<?php get_footer(); ?>
