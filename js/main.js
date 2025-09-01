class WebSolutionsDev {
    constructor() {
        this.init();
    }

    init() {
        this.setupLoadingScreen();
        this.setupMobileNavigation();
        this.setupContactForm();
        this.setupPortfolioFilters();
        this.setupExpertiseTabs();
        this.setupScrollEffects();
        this.setupTouchInteractions();
        this.setupTechBackground();
    }

    setupLoadingScreen() {
        const loadingScreen = document.getElementById('loading-screen');
        if (!loadingScreen) {
            console.log('Loading screen element not found');
            return;
        }

        console.log('Setting up loading screen...');

        // Function to hide and remove loading screen
        const hideLoading = () => {
            if (!loadingScreen || !loadingScreen.parentNode) {
                console.log('Loading screen already removed or not found');
                return;
            }
            
            console.log('Hiding loading screen...');
            
            // Add hidden class for smooth transition
            loadingScreen.classList.add('hidden');
            
            // Remove from DOM after transition completes
            setTimeout(() => {
                if (loadingScreen && loadingScreen.parentNode) {
                    loadingScreen.parentNode.removeChild(loadingScreen);
                    console.log('Loading screen removed from DOM');
                }
            }, 500);
        };

        // Check if page is already loaded
        if (document.readyState === 'complete') {
            console.log('Page already loaded, hiding loading screen immediately');
            hideLoading();
            return;
        }

        // Listen for page load event
        window.addEventListener('load', () => {
            console.log('Page load event fired, hiding loading screen');
            // Small delay to ensure smooth transition
            setTimeout(hideLoading, 300);
        });

        // Fallback timeout to prevent infinite loading
        setTimeout(() => {
            console.log('Fallback timeout reached, forcing loading screen hide');
            hideLoading();
        }, 2000);

        // Add manual override for debugging
        window.forceHideLoading = hideLoading;
        
        // Additional safety: hide on any user interaction
        const hideOnInteraction = () => {
            console.log('User interaction detected, hiding loading screen');
            hideLoading();
            document.removeEventListener('click', hideOnInteraction);
            document.removeEventListener('keydown', hideOnInteraction);
            document.removeEventListener('scroll', hideOnInteraction);
        };
        
        document.addEventListener('click', hideOnInteraction);
        document.addEventListener('keydown', hideOnInteraction);
        document.addEventListener('scroll', hideOnInteraction);

        // Emergency removal after longer timeout
        setTimeout(() => {
            if (loadingScreen && loadingScreen.parentNode) {
                console.log('Emergency timeout: forcing loading screen removal');
                loadingScreen.classList.add('force-hidden');
                setTimeout(() => {
                    if (loadingScreen && loadingScreen.parentNode) {
                        loadingScreen.parentNode.removeChild(loadingScreen);
                        console.log('Loading screen emergency removed');
                    }
                }, 100);
            }
        }, 5000);
    }

    setupMobileNavigation() {
        const navToggle = document.querySelector('.nav-toggle');
        const navMenu = document.querySelector('.nav-menu');
        const navLinks = document.querySelectorAll('.nav-link');
        
        if (!navToggle || !navMenu) return;

        navToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            navToggle.classList.toggle('active');
        });

        // Close menu when navigation links are clicked
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('active');
                navToggle.classList.remove('active');
            });
        });

        // Close menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!navToggle.contains(e.target) && !navMenu.contains(e.target)) {
                navMenu.classList.remove('active');
                navToggle.classList.remove('active');
            }
        });
    }

    setupContactForm() {
        const contactForm = document.getElementById('contact-form');
        if (!contactForm || contactForm.dataset.bound === '1') return;
        contactForm.dataset.bound = '1';

        // Simple form validation and submission
        console.log('Adding submit event listener to form');
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitButton = contactForm.querySelector('.submit-button');
            const originalHTML = submitButton ? submitButton.innerHTML : '';
            const loader = submitButton ? submitButton.querySelector('.button-loader') : null;
            const btnText = submitButton ? submitButton.querySelector('.button-text') : null;

            // Set loading state
            if (submitButton) {
                submitButton.disabled = true;
                if (btnText) btnText.textContent = 'Sending...';
                if (loader) loader.style.display = 'inline-block';
            }

            try {
                const formData = new FormData(contactForm);

                // Basic validation
                const name = formData.get('name')?.trim();
                const email = formData.get('email')?.trim();
                const message = formData.get('message')?.trim();
                if (!name || !email || !message) {
                    throw new Error('Please fill in all required fields');
                }
                if (!email.includes('@')) {
                    throw new Error('Please enter a valid email address');
                }

                // Submit via AJAX
                const response = await fetch('send-email-secure.php', {
                    method: 'POST',
                    body: formData
                });
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                const result = await response.json();
                if (result && result.success) {
                    this.showNotification(result.message || 'Message sent successfully.', 'success');
                    contactForm.reset();
                } else {
                    this.showNotification((result && result.message) || 'Failed to send message.', 'error');
                }
            } catch (err) {
                this.showNotification(err?.message || 'Failed to send message. Please try again.', 'error');
            } finally {
                // Restore button state
                if (submitButton) {
                    submitButton.disabled = false;
                    if (btnText) btnText.textContent = 'Send Message';
                    if (loader) loader.style.display = 'none';
                }
            }
        });
        
        // Real-time validation feedback
        const inputs = contactForm.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('blur', () => {
                if (input.hasAttribute('required') && !input.value.trim()) {
                    input.classList.add('error');
                } else {
                    input.classList.remove('error');
                }
            });
            
            input.addEventListener('input', () => {
                if (input.classList.contains('error') && input.value.trim()) {
                    input.classList.remove('error');
                }
            });
        });
    }

    setupPortfolioFilters() {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const portfolioItems = document.querySelectorAll('.portfolio-item');
        
        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                const filter = button.getAttribute('data-filter');
                
                // Update active button
                filterButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
                
                // Filter portfolio items
                portfolioItems.forEach(item => {
                    if (filter === 'all' || item.getAttribute('data-category').includes(filter)) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    }

    setupExpertiseTabs() {
        const tabButtons = document.querySelectorAll('.tab-button');
        const categoryPanels = document.querySelectorAll('.category-panel');
        
        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                const category = button.getAttribute('data-category');
                
                // Update active tab
                tabButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
                
                // Show corresponding panel
                categoryPanels.forEach(panel => {
                    if (panel.getAttribute('data-category') === category) {
                        panel.classList.add('active');
                    } else {
                        panel.classList.remove('active');
                    }
                });
            });
        });
    }

    setupScrollEffects() {
        const navbar = document.querySelector('.navbar');
        
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    setupTouchInteractions() {
        // Add touch feedback for mobile
        const interactiveElements = document.querySelectorAll('button, .portfolio-item, .service-card');
        
        interactiveElements.forEach(element => {
            element.addEventListener('touchstart', () => {
                element.style.transform = 'scale(0.98)';
            });
            
            element.addEventListener('touchend', () => {
                element.style.transform = 'scale(1)';
            });
        });
    }

    setupTechBackground() {
        const techObjects = document.querySelectorAll('.tech-object');
        
        techObjects.forEach(obj => {
            // Parallax effect
            obj.addEventListener('mousemove', (e) => {
                const rect = obj.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const moveX = (x - rect.width / 2) * 0.1;
                const moveY = (y - rect.height / 2) * 0.1;
                
                obj.style.transform = `translate(${moveX}px, ${moveY}px)`;
            });
            
            // Hover effects
            obj.addEventListener('mouseenter', () => {
                obj.classList.add('active');
            });
            
            obj.addEventListener('mouseleave', () => {
                obj.classList.remove('active');
            });
            
            // Click effects
            obj.addEventListener('click', () => {
                this.activateCircuit(obj);
            });
        });
    }

    activateCircuit(obj) {
        // Add pulse animation
        obj.style.animation = 'circuitPulse 0.6s ease-out';
        
        // Remove animation after it completes
        setTimeout(() => {
            obj.style.animation = '';
        }, 600);
    }

    showNotification(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <div class="notification-content">
                <span>${message}</span>
                <button class="notification-close">&times;</button>
            </div>
        `;
        
        // Add to page
        document.body.appendChild(notification);
        
        // Show notification
        setTimeout(() => {
            notification.classList.add('show');
        }, 100);
        
        // Auto-hide after 5 seconds
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        }, 5000);
        
        // Close button
        const closeBtn = notification.querySelector('.notification-close');
        closeBtn.addEventListener('click', () => {
            notification.classList.remove('show');
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        });
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    new WebSolutionsDev();
});

// Global function to manually remove loading screen (for debugging)
window.removeLoadingScreen = function() {
    const loadingScreen = document.getElementById('loading-screen');
    if (loadingScreen) {
        console.log('Manually removing loading screen...');
        loadingScreen.classList.add('force-hidden');
        if (loadingScreen.parentNode) {
            loadingScreen.parentNode.removeChild(loadingScreen);
        }
        console.log('Loading screen manually removed');
    } else {
        console.log('No loading screen found to remove');
    }
};

// Additional safety: remove loading screen after a longer timeout
setTimeout(() => {
    const loadingScreen = document.getElementById('loading-screen');
    if (loadingScreen) {
        console.log('Global emergency timeout: forcing loading screen removal');
        loadingScreen.classList.add('force-hidden');
        if (loadingScreen.parentNode) {
            loadingScreen.parentNode.removeChild(loadingScreen);
        }
    }
}, 8000);

// Add notification styles
const style = document.createElement('style');
style.textContent = `
    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        padding: 1rem;
        z-index: 1000;
        transform: translateX(100%);
        transition: transform 0.3s ease;
        max-width: 400px;
    }
    
    .notification.show {
        transform: translateX(0);
    }
    
    .notification-success {
        border-color: #10b981;
        background: #f0fdf4;
    }
    
    .notification-error {
        border-color: #ef4444;
        background: #fef2f2;
    }
    
    .notification-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }
    
    .notification-close {
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: #6b7280;
        padding: 0;
        line-height: 1;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
document.head.appendChild(style);
