/**
 * AI Tools Directory - Main JavaScript
 * Handles search, filtering, animations, and interactivity
 */

(function() {
    'use strict';

    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        initSearch();
        initCategoryFilter();
        initStatsCounter();
        initScrollAnimations();
        initToolCards();
    });

    /**
     * Search functionality
     */
    function initSearch() {
        const searchInput = document.getElementById('tool-search');
        if (!searchInput) return;

        const toolCards = document.querySelectorAll('.tool-card');
        const categoriesGrid = document.getElementById('categories-grid');
        const toolsGrid = document.getElementById('tools-grid');

        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase().trim();
            
            if (searchTerm.length === 0) {
                // Show all tools and categories
                toolCards.forEach(card => {
                    card.style.display = 'block';
                    card.classList.add('fade-in');
                });
                if (categoriesGrid) {
                    categoriesGrid.querySelectorAll('.category-card').forEach(card => {
                        card.style.display = 'block';
                    });
                }
                return;
            }

            // Filter tools
            let visibleCount = 0;
            toolCards.forEach(card => {
                const toolName = card.getAttribute('data-tool-name') || '';
                const category = card.getAttribute('data-category') || '';
                const description = card.querySelector('.tool-description')?.textContent.toLowerCase() || '';
                
                const matches = 
                    toolName.includes(searchTerm) ||
                    category.toLowerCase().includes(searchTerm) ||
                    description.includes(searchTerm);

                if (matches) {
                    card.style.display = 'block';
                    card.classList.add('fade-in');
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Filter categories
            if (categoriesGrid) {
                categoriesGrid.querySelectorAll('.category-card').forEach(card => {
                    const categoryName = card.querySelector('.category-name')?.textContent.toLowerCase() || '';
                    if (categoryName.includes(searchTerm)) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }

            // Show message if no results
            showNoResultsMessage(visibleCount === 0 && searchTerm.length > 0);
        });

        // Clear search on Escape key
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                e.target.value = '';
                e.target.dispatchEvent(new Event('input'));
            }
        });
    }

    /**
     * Category filter functionality
     */
    function initCategoryFilter() {
        const categoryCards = document.querySelectorAll('.category-card');
        const toolCards = document.querySelectorAll('.tool-card');

        categoryCards.forEach(card => {
            card.addEventListener('click', function() {
                const selectedCategory = this.getAttribute('data-category');
                
                // Update active state
                categoryCards.forEach(c => c.classList.remove('active'));
                this.classList.add('active');

                // Filter tools
                toolCards.forEach(toolCard => {
                    const toolCategory = toolCard.getAttribute('data-category');
                    if (selectedCategory === toolCategory) {
                        toolCard.style.display = 'block';
                        toolCard.classList.add('fade-in');
                    } else {
                        toolCard.style.display = 'none';
                    }
                });

                // Scroll to tools section
                const toolsSection = document.getElementById('tools');
                if (toolsSection) {
                    toolsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    }

    /**
     * Animated counter for stats
     */
    function initStatsCounter() {
        const statNumbers = document.querySelectorAll('.stat-number');
        
        const observerOptions = {
            threshold: 0.5,
            rootMargin: '0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.classList.contains('counted')) {
                    entry.target.classList.add('counted');
                    animateCounter(entry.target);
                }
            });
        }, observerOptions);

        statNumbers.forEach(stat => {
            observer.observe(stat);
        });
    }

    function animateCounter(element) {
        const target = parseInt(element.getAttribute('data-count')) || 0;
        const duration = 2000; // 2 seconds
        const steps = 60;
        const increment = target / steps;
        let current = 0;
        let step = 0;

        const timer = setInterval(function() {
            step++;
            current = Math.min(Math.ceil(increment * step), target);
            element.textContent = current.toLocaleString();
            
            if (step >= steps || current >= target) {
                element.textContent = target.toLocaleString();
                clearInterval(timer);
            }
        }, duration / steps);
    }

    /**
     * Scroll animations
     */
    function initScrollAnimations() {
        const animatedElements = document.querySelectorAll('.tool-card, .category-card, .section-title');
        
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        animatedElements.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });
    }

    /**
     * Tool card interactions
     */
    function initToolCards() {
        const toolCards = document.querySelectorAll('.tool-card');
        
        toolCards.forEach(card => {
            // Add hover effect
            card.addEventListener('mouseenter', function() {
                this.style.transition = 'all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
            });

            // Click to expand (optional feature)
            card.addEventListener('click', function(e) {
                // Don't trigger if clicking on a link
                if (e.target.tagName === 'A') return;
                
                // Toggle expanded state
                this.classList.toggle('expanded');
            });
        });
    }

    /**
     * Show no results message
     */
    function showNoResultsMessage(show) {
        let message = document.getElementById('no-results-message');
        
        if (show && !message) {
            message = document.createElement('div');
            message.id = 'no-results-message';
            message.style.cssText = `
                text-align: center;
                padding: 3rem 2rem;
                color: #64748b;
                font-size: 1.2rem;
            `;
            message.innerHTML = `
                <p style="margin-bottom: 1rem;">🔍 No tools found matching your search.</p>
                <p style="font-size: 1rem;">Try different keywords or browse by category above.</p>
            `;
            
            const toolsGrid = document.getElementById('tools-grid');
            if (toolsGrid && toolsGrid.parentNode) {
                toolsGrid.parentNode.insertBefore(message, toolsGrid);
            }
        } else if (!show && message) {
            message.remove();
        }
    }

    /**
     * Smooth scroll for anchor links
     */
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href === '#') return;
            
            e.preventDefault();
            const target = document.querySelector(href);
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    /**
     * Add parallax effect to hero section (optional enhancement)
     */
    window.addEventListener('scroll', function() {
        const hero = document.querySelector('.hero-section');
        if (hero) {
            const scrolled = window.pageYOffset;
            const rate = scrolled * 0.5;
            hero.style.transform = `translateY(${rate}px)`;
        }
    });

})();
