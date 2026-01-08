<!DOCTYPE html>
<html <?php language_attributes(); ?> class="dark">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#0EA5E9",
                        "background-light": "#F8FAFC",
                        "background-dark": "#0A0C10",
                        accent: {
                            cyan: "#22D3EE",
                            pink: "#F472B6",
                            orange: "#FB923C",
                            indigo: "#818CF8",
                            emerald: "#34D399",
                            amber: "#FBBF24"
                        }
                    },
                    fontFamily: {
                        display: ["'Plus Jakarta Sans'", "sans-serif"],
                    },
                    borderRadius: {
                        DEFAULT: "1rem",
                        '2xl': '1.5rem',
                        '3xl': '2rem'
                    },
                },
            },
        };
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #fff 0%, #94A3B8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .gradient-text-primary {
            background: linear-gradient(135deg, #0EA5E9 0%, #22D3EE 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-glow {
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(14, 165, 233, 0.15) 0%, transparent 70%);
            z-index: -1;
            filter: blur(80px);
        }
        
        .mesh-gradient {
            background-color: #0A0C10;
            background-image: 
                radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 50%), 
                radial-gradient(at 50% 0%, hsla(225,39%,30%,0.2) 0, transparent 50%), 
                radial-gradient(at 100% 0%, hsla(263,70%,50%,0.15) 0, transparent 50%);
        }
        
        .glow-cyan { border-color: rgba(34, 211, 238, 0.3); box-shadow: 0 0 20px rgba(34, 211, 238, 0.1); }
        .glow-purple { border-color: rgba(168, 85, 247, 0.3); box-shadow: 0 0 20px rgba(168, 85, 247, 0.1); }
        .glow-orange { border-color: rgba(251, 146, 60, 0.3); box-shadow: 0 0 20px rgba(251, 146, 60, 0.1); }
        .glow-pink { border-color: rgba(244, 114, 182, 0.3); box-shadow: 0 0 20px rgba(244, 114, 182, 0.1); }
        .glow-emerald { border-color: rgba(52, 211, 153, 0.3); box-shadow: 0 0 20px rgba(52, 211, 153, 0.1); }
        .glow-indigo { border-color: rgba(129, 140, 248, 0.3); box-shadow: 0 0 20px rgba(129, 140, 248, 0.1); }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-8px);
            border-color: rgba(14, 165, 233, 0.5);
        }
        
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #475569; }
        
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-background-dark text-slate-100 mesh-gradient min-h-screen overflow-x-hidden">
    <!-- Background glows -->
    <div class="fixed top-[-10%] left-[-10%] w-[50%] h-[50%] bg-blue-500/10 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="fixed bottom-[-10%] right-[-10%] w-[50%] h-[50%] bg-purple-500/10 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="fixed top-1/4 -right-12 w-64 h-64 bg-primary/10 rounded-full blur-[120px] -z-10 animate-pulse pointer-events-none"></div>
    
    <!-- Navigation -->
    <nav class="sticky top-0 z-50 px-4 md:px-6 py-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between glass rounded-2xl px-4 md:px-6 py-3">
            <!-- Logo -->
            <a href="<?php echo home_url(); ?>" class="flex items-center gap-2">
                <div class="w-8 h-8 bg-gradient-to-tr from-primary to-accent-indigo rounded-lg flex items-center justify-center">
                    <span class="material-symbols-rounded text-white text-xl">auto_awesome</span>
                </div>
                <span class="font-extrabold text-xl tracking-tight">AI<span class="text-primary">Tools</span></span>
            </a>
            
            <!-- Desktop Nav -->
            <div class="hidden md:flex items-center gap-8">
                <a class="text-sm font-medium hover:text-primary transition-colors" href="<?php echo home_url(); ?>">Home</a>
                <a class="text-sm font-medium hover:text-primary transition-colors" href="<?php echo get_post_type_archive_link('post'); ?>">Directory</a>
                <?php
                $categories = get_categories(array('number' => 5, 'orderby' => 'count', 'order' => 'DESC'));
                if ($categories) : ?>
                <div class="relative group">
                    <a class="text-sm font-medium hover:text-primary transition-colors flex items-center gap-1" href="#">
                        Categories
                        <span class="material-symbols-rounded text-sm">expand_more</span>
                    </a>
                    <div class="absolute top-full left-0 mt-2 w-48 glass rounded-xl p-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                        <?php foreach ($categories as $cat) : ?>
                        <a href="<?php echo get_category_link($cat->term_id); ?>" class="block px-4 py-2 text-sm hover:bg-white/10 rounded-lg transition-colors">
                            <?php echo esc_html($cat->name); ?>
                            <span class="text-slate-500 text-xs ml-2">(<?php echo $cat->count; ?>)</span>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                <a class="text-sm font-medium hover:text-primary transition-colors" href="#newsletter">Newsletter</a>
            </div>
            
            <!-- Right side -->
            <div class="flex items-center gap-3">
                <button class="p-2 hover:bg-white/10 rounded-full transition-colors">
                    <span class="material-symbols-rounded">search</span>
                </button>
                <a href="<?php echo home_url('/wp-admin/post-new.php'); ?>" class="hidden sm:flex bg-primary text-white px-5 py-2 rounded-xl font-semibold text-sm hover:opacity-90 transition-all shadow-lg shadow-primary/20">
                    Submit Tool
                </a>
                <!-- Mobile menu button -->
                <button class="md:hidden p-2 hover:bg-white/10 rounded-full transition-colors" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
                    <span class="material-symbols-rounded">menu</span>
                </button>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden mt-2 glass rounded-2xl p-4">
            <a class="block py-3 px-4 text-sm font-medium hover:bg-white/10 rounded-xl transition-colors" href="<?php echo home_url(); ?>">Home</a>
            <a class="block py-3 px-4 text-sm font-medium hover:bg-white/10 rounded-xl transition-colors" href="<?php echo get_post_type_archive_link('post'); ?>">Directory</a>
            <a class="block py-3 px-4 text-sm font-medium hover:bg-white/10 rounded-xl transition-colors" href="#categories">Categories</a>
            <a class="block py-3 px-4 text-sm font-medium hover:bg-white/10 rounded-xl transition-colors" href="#newsletter">Newsletter</a>
        </div>
    </nav>
