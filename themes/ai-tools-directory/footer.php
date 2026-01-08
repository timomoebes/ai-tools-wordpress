    <!-- Footer -->
    <footer class="mt-16 md:mt-20 border-t border-white/5 pt-12 md:pt-16 pb-8 px-4 md:px-6">
        <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 md:gap-12 mb-12">
            <!-- Brand -->
            <div class="space-y-6 sm:col-span-2 md:col-span-1">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-gradient-to-tr from-primary to-accent-indigo rounded-lg flex items-center justify-center">
                        <span class="material-symbols-rounded text-white text-xl">auto_awesome</span>
                    </div>
                    <span class="font-extrabold text-xl tracking-tight">AI<span class="text-primary">Tools</span></span>
                </div>
                <p class="text-slate-500 text-sm">
                    Discover the world's best AI tools and resources. Stay ahead in the age of intelligence.
                </p>
                <div class="flex gap-4">
                    <a href="#" class="w-10 h-10 glass rounded-full flex items-center justify-center hover:text-primary transition-colors">
                        <span class="material-symbols-rounded text-sm">public</span>
                    </a>
                    <a href="#" class="w-10 h-10 glass rounded-full flex items-center justify-center hover:text-primary transition-colors">
                        <span class="material-symbols-rounded text-sm">alternate_email</span>
                    </a>
                    <a href="#" class="w-10 h-10 glass rounded-full flex items-center justify-center hover:text-primary transition-colors">
                        <span class="material-symbols-rounded text-sm">share</span>
                    </a>
                </div>
            </div>
            
            <!-- Directory Links -->
            <div>
                <h4 class="font-bold mb-4 md:mb-6">Directory</h4>
                <ul class="space-y-3 md:space-y-4 text-sm text-slate-500">
                    <li><a class="hover:text-white transition-colors" href="<?php echo home_url(); ?>">Popular Tools</a></li>
                    <li><a class="hover:text-white transition-colors" href="<?php echo home_url(); ?>">Newly Added</a></li>
                    <li><a class="hover:text-white transition-colors" href="<?php echo home_url(); ?>">Top Rated</a></li>
                    <li><a class="hover:text-white transition-colors" href="<?php echo home_url(); ?>">Free Tools</a></li>
                </ul>
            </div>
            
            <!-- Categories -->
            <div>
                <h4 class="font-bold mb-4 md:mb-6">Categories</h4>
                <ul class="space-y-3 md:space-y-4 text-sm text-slate-500">
                    <?php
                    $footer_cats = get_categories(array('number' => 4, 'orderby' => 'count', 'order' => 'DESC'));
                    foreach ($footer_cats as $cat) :
                    ?>
                    <li><a class="hover:text-white transition-colors" href="<?php echo get_category_link($cat->term_id); ?>"><?php echo esc_html($cat->name); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <!-- Newsletter -->
            <div>
                <h4 class="font-bold mb-4 md:mb-6">Join Newsletter</h4>
                <p class="text-slate-500 text-sm mb-4">Get the latest AI news and tools delivered to your inbox.</p>
                <form class="flex flex-col sm:flex-row gap-2">
                    <input class="bg-white/5 border-white/10 rounded-xl px-4 py-2.5 text-sm w-full focus:ring-primary focus:border-primary" placeholder="email@example.com" type="email">
                    <button type="submit" class="bg-primary px-4 py-2.5 rounded-xl text-white font-bold text-sm hover:bg-primary/90 transition-colors whitespace-nowrap">Join</button>
                </form>
            </div>
        </div>
        
        <!-- Bottom bar -->
        <div class="max-w-7xl mx-auto pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-slate-600">
            <p>© <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
            <div class="flex gap-6 md:gap-8">
                <a class="hover:text-slate-400 transition-colors" href="#">Terms of Service</a>
                <a class="hover:text-slate-400 transition-colors" href="#">Privacy Policy</a>
                <a class="hover:text-slate-400 transition-colors" href="#">Cookie Policy</a>
            </div>
        </div>
    </footer>
    
    <!-- Mobile FAB -->
    <a href="<?php echo home_url('/wp-admin/post-new.php'); ?>" class="fixed bottom-6 right-6 md:hidden w-14 h-14 bg-primary rounded-full shadow-2xl shadow-primary/30 flex items-center justify-center text-white z-50 hover:scale-110 transition-transform">
        <span class="material-symbols-rounded">add</span>
    </a>
    
    <?php wp_footer(); ?>
</body>
</html>
