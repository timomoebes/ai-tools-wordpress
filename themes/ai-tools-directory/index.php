<?php
/**
 * Main template file - fallback for all pages
 */
get_header();
?>

<main class="max-w-7xl mx-auto px-4 md:px-6 py-8 md:py-12">
    
    <?php if (have_posts()) : ?>
    
    <header class="mb-8 md:mb-12">
        <div class="flex items-center gap-2 text-primary mb-4">
            <span class="material-symbols-rounded">apps</span>
            <span class="text-sm font-bold uppercase tracking-wider">AI Tools</span>
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold mb-4">
            <span class="gradient-text">Latest AI Tools</span>
        </h1>
        <p class="text-slate-400 text-lg max-w-2xl">
            Explore our collection of cutting-edge AI tools to enhance your workflow.
        </p>
    </header>
    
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
        ?>
        <a href="<?php the_permalink(); ?>" class="glass-card <?php echo $glow; ?> rounded-3xl p-5 md:p-6 group hover:-translate-y-2 transition-all duration-300 block">
            <div class="flex justify-between items-start mb-4">
                <div class="bg-white/10 p-3 rounded-2xl border border-white/5">
                    <span class="material-symbols-rounded text-2xl md:text-3xl text-<?php echo $accent; ?>">smart_toy</span>
                </div>
                <span class="bg-<?php echo $accent; ?>/20 text-<?php echo $accent; ?> text-[10px] font-bold px-2 py-1 rounded-full border border-<?php echo $accent; ?>/30 uppercase">
                    <?php echo esc_html($cat_name); ?>
                </span>
            </div>
            
            <h3 class="text-lg md:text-xl font-bold mb-2 group-hover:text-primary transition-colors"><?php the_title(); ?></h3>
            <p class="text-slate-400 text-sm mb-4 line-clamp-2"><?php echo wp_trim_words(get_the_excerpt(), 18); ?></p>
            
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
        <?php
        the_posts_pagination(array(
            'mid_size' => 2,
            'prev_text' => '<span class="material-symbols-rounded">chevron_left</span>',
            'next_text' => '<span class="material-symbols-rounded">chevron_right</span>',
        ));
        ?>
    </nav>
    
    <?php else : ?>
    
    <div class="text-center py-16">
        <div class="w-24 h-24 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="material-symbols-rounded text-5xl text-slate-600">search_off</span>
        </div>
        <h2 class="text-2xl font-bold mb-2">No tools found</h2>
        <p class="text-slate-400 mb-8">Check back soon for new AI tools!</p>
        <a href="<?php echo home_url(); ?>" class="inline-flex items-center gap-2 bg-primary px-6 py-3 rounded-xl font-bold hover:bg-primary/90 transition-colors">
            <span class="material-symbols-rounded">home</span>
            Back to Home
        </a>
    </div>
    
    <?php endif; ?>
    
</main>

<?php get_footer(); ?>
