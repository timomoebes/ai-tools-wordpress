<?php get_header(); ?>

<!-- Hero Section -->
<header class="relative pt-16 pb-12 md:pt-20 md:pb-16 px-4 md:px-6 text-center overflow-hidden">
    <div class="hero-glow top-0 left-1/2 -translate-x-1/2"></div>
    <div class="max-w-4xl mx-auto relative z-10">
        <!-- Badge -->
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 border border-primary/20 text-primary text-xs font-bold uppercase tracking-widest mb-6">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-primary"></span>
            </span>
            <?php 
            $total_tools = wp_count_posts('post')->publish;
            echo $total_tools . ' Tools Available';
            ?>
        </div>
        
        <!-- Title -->
        <h1 class="text-4xl sm:text-5xl md:text-7xl font-extrabold mb-6 md:mb-8 tracking-tight leading-tight">
            <span class="gradient-text">Find the best AI</span><br>
            <span class="gradient-text">for your </span><span class="text-primary">next task</span>
        </h1>
        
        <!-- Subtitle -->
        <p class="text-slate-400 text-base md:text-xl max-w-2xl mx-auto mb-8 md:mb-12 px-4">
            Curated directory of the world's most powerful AI tools to supercharge your workflow. Discover, compare, and integrate.
        </p>
        
        <!-- Search Box -->
        <div class="relative max-w-2xl mx-auto group px-4">
            <div class="absolute -inset-1 bg-gradient-to-r from-primary via-accent-cyan to-accent-indigo rounded-3xl blur opacity-25 group-focus-within:opacity-50 transition duration-500"></div>
            <form action="<?php echo home_url('/'); ?>" method="get" class="relative glass rounded-2xl flex items-center p-2">
                <span class="material-symbols-rounded ml-4 text-slate-400">search</span>
                <input name="s" class="w-full bg-transparent border-none focus:ring-0 text-base md:text-lg px-4 py-3 placeholder:text-slate-500" placeholder="Search AI tools, categories, or features..." type="text">
                <button type="submit" class="bg-primary hover:bg-primary/90 text-white px-6 md:px-8 py-3 rounded-xl font-bold transition-all shadow-lg shadow-primary/30 text-sm md:text-base">
                    Search
                </button>
            </form>
        </div>
    </div>
</header>

<!-- Featured AI Tools Section -->
<section class="py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 md:px-6">
        <div class="flex items-center justify-between mb-6 md:mb-8">
            <div class="flex items-center gap-2">
                <span class="material-symbols-rounded text-primary">auto_awesome</span>
                <h2 class="text-xl md:text-2xl font-bold">Featured AI Tools</h2>
            </div>
            <div class="flex gap-2">
                <button onclick="scrollFeatured(-1)" class="p-2 glass rounded-full hover:bg-white/10 transition-colors">
                    <span class="material-symbols-rounded">chevron_left</span>
                </button>
                <button onclick="scrollFeatured(1)" class="p-2 glass rounded-full hover:bg-white/10 transition-colors">
                    <span class="material-symbols-rounded">chevron_right</span>
                </button>
            </div>
        </div>
        
        <div id="featured-scroll" class="flex gap-4 md:gap-6 overflow-x-auto pb-8 snap-x no-scrollbar">
            <?php
            $featured_args = array(
                'post_type' => 'post',
                'posts_per_page' => 6,
                'orderby' => 'date',
                'order' => 'DESC',
            );
            $featured_query = new WP_Query($featured_args);
            
            $glow_classes = array('glow-cyan', 'glow-pink', 'glow-orange', 'glow-indigo', 'glow-emerald', 'glow-purple');
            $accent_colors = array('accent-cyan', 'accent-pink', 'accent-orange', 'accent-indigo', 'accent-emerald', 'accent-purple');
            $i = 0;
            
            if ($featured_query->have_posts()) :
                while ($featured_query->have_posts()) : $featured_query->the_post();
                    $category = get_the_category();
                    $cat_name = $category ? $category[0]->name : 'AI Tool';
                    $glow = $glow_classes[$i % count($glow_classes)];
                    $accent = $accent_colors[$i % count($accent_colors)];
                    $website = get_post_meta(get_the_ID(), 'website', true);
            ?>
            <div class="min-w-[300px] md:min-w-[380px] snap-center group">
                <div class="glass-card h-64 rounded-3xl p-5 md:p-6 flex flex-col justify-between relative overflow-hidden transition-all duration-500 group-hover:border-primary/50 group-hover:-translate-y-2 <?php echo $glow; ?>">
                    <!-- Glow effect -->
                    <div class="absolute -right-10 -top-10 w-48 h-48 bg-<?php echo $accent; ?>/10 rounded-full blur-3xl group-hover:bg-<?php echo $accent; ?>/20 transition-all"></div>
                    
                    <!-- Top section -->
                    <div class="flex justify-between items-start relative z-10">
                        <div class="bg-white/10 p-3 rounded-2xl border border-white/5">
                            <span class="material-symbols-rounded text-3xl text-<?php echo $accent; ?>">smart_toy</span>
                        </div>
                        <span class="bg-<?php echo $accent; ?>/20 text-<?php echo $accent; ?> text-xs font-bold px-3 py-1 rounded-full border border-<?php echo $accent; ?>/30">
                            <?php echo esc_html($cat_name); ?>
                        </span>
                    </div>
                    
                    <!-- Bottom section -->
                    <div class="relative z-10">
                        <h3 class="text-xl md:text-2xl font-bold mb-2"><?php the_title(); ?></h3>
                        <p class="text-slate-400 text-sm mb-4 line-clamp-2"><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                        <a href="<?php the_permalink(); ?>" class="w-full bg-primary py-3 rounded-xl font-bold flex items-center justify-center gap-2 group/btn hover:bg-primary/90 transition-colors">
                            Explore Tool
                            <span class="material-symbols-rounded text-sm transition-transform group-hover/btn:translate-x-1">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
            <?php
                    $i++;
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
</section>

<!-- Main Content: Categories + Tools List -->
<main class="max-w-7xl mx-auto px-4 md:px-6 py-8 md:py-12 grid grid-cols-1 lg:grid-cols-4 gap-8 md:gap-12">
    
    <!-- Sidebar: Categories -->
    <aside class="lg:col-span-1 space-y-6 md:space-y-8" id="categories">
        <div class="glass-card p-5 md:p-6 rounded-3xl">
            <h3 class="text-lg font-bold mb-4 md:mb-6 flex items-center gap-2">
                <span class="material-symbols-rounded text-primary">category</span>
                Categories
            </h3>
            <ul class="space-y-2">
                <?php
                $categories = get_categories(array(
                    'orderby' => 'count',
                    'order' => 'DESC',
                    'number' => 8,
                    'hide_empty' => true,
                ));
                
                $cat_icons = array(
                    'Image Generation' => 'image',
                    'Video Generation' => 'videocam',
                    'Text Generation' => 'description',
                    'Music Generation' => 'music_note',
                    'Voice Generation' => 'record_voice_over',
                    'Design' => 'palette',
                    'Productivity' => 'bolt',
                    'Content Writing' => 'edit_note',
                    'Translation' => 'translate',
                    'Meeting Assistant' => 'groups',
                    'Transcription' => 'mic',
                    'Search/Research' => 'search',
                    'Video/Audio Editing' => 'movie_edit',
                    'Image Enhancement' => 'auto_fix_high',
                    '3D Generation' => 'view_in_ar',
                    'Writing Assistant' => 'draw',
                );
                
                $first = true;
                foreach ($categories as $cat) :
                    $icon = isset($cat_icons[$cat->name]) ? $cat_icons[$cat->name] : 'category';
                ?>
                <li>
                    <a href="<?php echo get_category_link($cat->term_id); ?>" 
                       class="w-full flex items-center justify-between p-3 rounded-xl font-medium transition-colors <?php echo $first ? 'bg-primary text-white' : 'hover:bg-white/5 text-slate-400 hover:text-white'; ?>">
                        <span class="flex items-center gap-3">
                            <span class="material-symbols-rounded text-sm"><?php echo $icon; ?></span>
                            <?php echo esc_html($cat->name); ?>
                        </span>
                        <span class="text-xs <?php echo $first ? 'bg-black/20' : 'bg-white/5'; ?> px-2 py-0.5 rounded-md"><?php echo $cat->count; ?></span>
                    </a>
                </li>
                <?php 
                    $first = false;
                endforeach; 
                ?>
            </ul>
        </div>
        
        <!-- Newsletter CTA -->
        <div id="newsletter" class="relative h-64 rounded-3xl overflow-hidden group">
            <div class="absolute inset-0 bg-gradient-to-br from-primary/20 to-accent-indigo/20"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
            <div class="absolute bottom-0 p-5 md:p-6 w-full">
                <h4 class="text-white font-bold text-xl mb-2">Stay Updated</h4>
                <p class="text-white/70 text-sm mb-4">Get the latest AI tools delivered to your inbox weekly.</p>
                <button class="text-primary text-sm font-bold flex items-center gap-2 group">
                    Subscribe Now
                    <span class="material-symbols-rounded text-sm transition-transform group-hover:translate-x-1">arrow_right_alt</span>
                </button>
            </div>
        </div>
    </aside>
    
    <!-- Main: Tools List -->
    <section class="lg:col-span-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 md:mb-8 gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="material-symbols-rounded text-primary">trending_up</span>
                    <h2 class="text-xl md:text-2xl font-bold">Today's Top Picks</h2>
                </div>
                <p class="text-slate-500 text-sm">The most popular AI tools trending right now.</p>
            </div>
            <a href="<?php echo get_post_type_archive_link('post'); ?>" class="text-primary text-sm font-bold flex items-center gap-1 hover:underline">
                View All <span class="material-symbols-rounded text-sm">trending_flat</span>
            </a>
        </div>
        
        <div class="space-y-4">
            <?php
            $tools_args = array(
                'post_type' => 'post',
                'posts_per_page' => 8,
                'orderby' => 'date',
                'order' => 'DESC',
            );
            $tools_query = new WP_Query($tools_args);
            
            $gradient_colors = array(
                array('from-indigo-500', 'to-purple-600', 'shadow-indigo-500/20'),
                array('from-emerald-500', 'to-teal-600', 'shadow-emerald-500/20'),
                array('from-rose-500', 'to-pink-600', 'shadow-rose-500/20'),
                array('from-amber-500', 'to-orange-600', 'shadow-amber-500/20'),
                array('from-cyan-500', 'to-blue-600', 'shadow-cyan-500/20'),
                array('from-violet-500', 'to-purple-600', 'shadow-violet-500/20'),
                array('from-fuchsia-500', 'to-pink-600', 'shadow-fuchsia-500/20'),
                array('from-lime-500', 'to-green-600', 'shadow-lime-500/20'),
            );
            
            $tool_icons = array(
                'Image Generation' => 'image',
                'Video Generation' => 'videocam',
                'Text Generation' => 'psychology',
                'Music Generation' => 'music_note',
                'Voice Generation' => 'record_voice_over',
                'Design' => 'palette',
                'Productivity' => 'bolt',
                'Content Writing' => 'edit_note',
                'Translation' => 'translate',
                'Meeting Assistant' => 'groups',
                'Transcription' => 'mic',
                'Search/Research' => 'travel_explore',
                'Video/Audio Editing' => 'movie_edit',
                'Image Enhancement' => 'auto_fix_high',
                '3D Generation' => 'view_in_ar',
                'Writing Assistant' => 'draw',
            );
            
            $j = 0;
            if ($tools_query->have_posts()) :
                while ($tools_query->have_posts()) : $tools_query->the_post();
                    $category = get_the_category();
                    $cat_name = $category ? $category[0]->name : 'AI Tool';
                    $colors = $gradient_colors[$j % count($gradient_colors)];
                    $icon = isset($tool_icons[$cat_name]) ? $tool_icons[$cat_name] : 'smart_toy';
                    $website = get_post_meta(get_the_ID(), 'website', true);
                    $time_diff = human_time_diff(get_the_time('U'), current_time('timestamp'));
            ?>
            <a href="<?php the_permalink(); ?>" class="glass-card hover:bg-white/[0.05] p-4 md:p-5 rounded-2xl flex items-center gap-4 md:gap-6 transition-all border-white/5 group block">
                <!-- Icon -->
                <div class="w-14 h-14 md:w-16 md:h-16 bg-gradient-to-br <?php echo $colors[0]; ?> <?php echo $colors[1]; ?> rounded-2xl flex-shrink-0 flex items-center justify-center overflow-hidden shadow-lg <?php echo $colors[2]; ?>">
                    <span class="material-symbols-rounded text-white text-2xl md:text-3xl"><?php echo $icon; ?></span>
                </div>
                
                <!-- Content -->
                <div class="flex-grow min-w-0">
                    <div class="flex items-center gap-2 md:gap-3 mb-1 flex-wrap">
                        <h3 class="font-bold text-base md:text-lg truncate"><?php the_title(); ?></h3>
                        <?php if ($j < 3) : ?>
                        <span class="bg-primary/10 text-primary text-[10px] font-bold px-2 py-0.5 rounded uppercase whitespace-nowrap">Popular</span>
                        <?php endif; ?>
                    </div>
                    <p class="text-slate-400 text-xs md:text-sm line-clamp-1"><?php echo wp_trim_words(get_the_excerpt(), 12); ?></p>
                    <div class="flex items-center gap-3 md:gap-4 text-xs md:text-sm text-slate-500 mt-2">
                        <span class="flex items-center gap-1">
                            <span class="material-symbols-rounded text-xs">category</span>
                            <?php echo esc_html($cat_name); ?>
                        </span>
                        <span class="flex items-center gap-1">
                            <span class="material-symbols-rounded text-xs">schedule</span>
                            <?php echo $time_diff; ?> ago
                        </span>
                    </div>
                </div>
                
                <!-- Arrow -->
                <div class="hidden sm:flex items-center gap-4">
                    <span class="p-2 glass rounded-xl group-hover:bg-primary transition-colors group-hover:text-white">
                        <span class="material-symbols-rounded">arrow_forward</span>
                    </span>
                </div>
            </a>
            <?php
                    $j++;
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
        
        <!-- Load More -->
        <div class="text-center mt-8">
            <a href="<?php echo get_post_type_archive_link('post'); ?>" class="inline-flex items-center gap-2 glass px-8 py-3 rounded-xl font-bold hover:bg-white/10 transition-colors">
                View All Tools
                <span class="material-symbols-rounded">arrow_forward</span>
            </a>
        </div>
    </section>
</main>

<!-- Recently Added Section -->
<section class="max-w-7xl mx-auto px-4 md:px-6 py-12 md:py-16">
    <div class="flex items-center gap-2 mb-6 md:mb-8">
        <span class="material-symbols-rounded text-primary">new_releases</span>
        <h2 class="text-xl md:text-2xl font-bold">Recently Added</h2>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
        <?php
        $recent_args = array(
            'post_type' => 'post',
            'posts_per_page' => 4,
            'orderby' => 'date',
            'order' => 'DESC',
            'offset' => 8,
        );
        $recent_query = new WP_Query($recent_args);
        
        $k = 0;
        if ($recent_query->have_posts()) :
            while ($recent_query->have_posts()) : $recent_query->the_post();
                $category = get_the_category();
                $cat_name = $category ? $category[0]->name : 'AI Tool';
                $glow = $glow_classes[$k % count($glow_classes)];
                $accent = $accent_colors[$k % count($accent_colors)];
        ?>
        <a href="<?php the_permalink(); ?>" class="glass-card <?php echo $glow; ?> rounded-3xl p-5 group hover:-translate-y-2 transition-all duration-300 block">
            <div class="flex justify-between items-start mb-4">
                <div class="bg-white/10 p-2 rounded-xl border border-white/5">
                    <span class="material-symbols-rounded text-2xl text-<?php echo $accent; ?>">smart_toy</span>
                </div>
                <span class="text-[10px] font-bold text-<?php echo $accent; ?> uppercase tracking-wider"><?php echo esc_html($cat_name); ?></span>
            </div>
            <h3 class="text-lg font-bold mb-2"><?php the_title(); ?></h3>
            <p class="text-xs text-slate-400 mb-4 line-clamp-2"><?php echo wp_trim_words(get_the_excerpt(), 10); ?></p>
            <div class="flex items-center justify-between text-[11px] text-slate-400">
                <span class="flex items-center gap-1">
                    <span class="material-symbols-rounded text-xs">schedule</span>
                    <?php echo get_the_date('M j'); ?>
                </span>
                <span class="material-symbols-rounded text-sm opacity-0 group-hover:opacity-100 transition-opacity">arrow_forward</span>
            </div>
        </a>
        <?php
                $k++;
            endwhile;
            wp_reset_postdata();
        endif;
        ?>
    </div>
</section>

<script>
function scrollFeatured(direction) {
    const container = document.getElementById('featured-scroll');
    const scrollAmount = 400;
    container.scrollBy({
        left: direction * scrollAmount,
        behavior: 'smooth'
    });
}
</script>

<?php get_footer(); ?>
