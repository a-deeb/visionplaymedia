// Advanced Animations using GSAP and ScrollTrigger
// WebSolutionsDev Agency Site - Smooth Animations and Interactions

class AnimationController {
    constructor() {
        this.init();
    }

    init() {
        this.setupGSAP();
        this.setupScrollAnimations();
        this.setupHeroAnimations();
        this.setupServiceAnimations();
        this.setupPortfolioAnimations();
        this.setupContactAnimations();
        this.setupParallaxEffects();
        this.setupMouseEffects();
    }

    setupGSAP() {
        // Check if GSAP is available
        if (typeof gsap === 'undefined') {
            console.warn('GSAP not loaded. Advanced animations will not be available.');
            return;
        }

        // Register ScrollTrigger plugin
        if (typeof ScrollTrigger !== 'undefined') {
            gsap.registerPlugin(ScrollTrigger);
        }

        // Set default easing
        gsap.defaults({ ease: "power2.out" });
    }

    setupScrollAnimations() {
        if (typeof ScrollTrigger === 'undefined') return;

        // Fade in animations for sections
        gsap.utils.toArray('.section-header').forEach(header => {
            gsap.fromTo(header, 
                { 
                    opacity: 0, 
                    y: 50 
                },
                {
                    opacity: 1,
                    y: 0,
                    duration: 1,
                    scrollTrigger: {
                        trigger: header,
                        start: "top 80%",
                        end: "bottom 20%",
                        toggleActions: "play none none reverse"
                    }
                }
            );
        });

        // Stagger animations for service cards
        gsap.utils.toArray('.service-card').forEach((card, index) => {
            gsap.fromTo(card,
                {
                    opacity: 0,
                    y: 100,
                    scale: 0.8
                },
                {
                    opacity: 1,
                    y: 0,
                    scale: 1,
                    duration: 0.8,
                    delay: index * 0.1,
                    scrollTrigger: {
                        trigger: card,
                        start: "top 85%",
                        toggleActions: "play none none reverse"
                    }
                }
            );
        });

        // Skill bars animation
        gsap.utils.toArray('.skill-level').forEach(skill => {
            const level = skill.getAttribute('data-level');
            gsap.fromTo(skill,
                { width: "0%" },
                {
                    width: `${level}%`,
                    duration: 1.5,
                    ease: "power2.out",
                    scrollTrigger: {
                        trigger: skill,
                        start: "top 80%",
                        toggleActions: "play none none reverse"
                    }
                }
            );
        });

        // Portfolio items animation
        gsap.utils.toArray('.portfolio-item').forEach((item, index) => {
            gsap.fromTo(item,
                {
                    opacity: 0,
                    y: 60,
                    rotationY: 15
                },
                {
                    opacity: 1,
                    y: 0,
                    rotationY: 0,
                    duration: 0.8,
                    delay: index * 0.1,
                    scrollTrigger: {
                        trigger: item,
                        start: "top 85%",
                        toggleActions: "play none none reverse"
                    }
                }
            );
        });
    }

    setupHeroAnimations() {
        // Hero title animation
        const titleLines = gsap.utils.toArray('.title-line');
        gsap.fromTo(titleLines,
            {
                opacity: 0,
                y: 100,
                rotationX: 90
            },
            {
                opacity: 1,
                y: 0,
                rotationX: 0,
                duration: 1.2,
                stagger: 0.2,
                ease: "back.out(1.7)"
            }
        );

        // Hero subtitle animation
        gsap.fromTo('.hero-subtitle',
            {
                opacity: 0,
                y: 50
            },
            {
                opacity: 1,
                y: 0,
                duration: 1,
                delay: 0.8,
                ease: "power2.out"
            }
        );

        // Hero CTA buttons animation
        gsap.fromTo('.hero-cta',
            {
                opacity: 0,
                y: 30
            },
            {
                opacity: 1,
                y: 0,
                duration: 0.8,
                delay: 1.2,
                ease: "power2.out"
            }
        );

        // Floating elements animation
        gsap.fromTo('.floating-card',
            {
                opacity: 0,
                scale: 0,
                rotation: 180
            },
            {
                opacity: 1,
                scale: 1,
                rotation: 0,
                duration: 1,
                delay: 1.5,
                stagger: 0.2,
                ease: "back.out(1.7)"
            }
        );

        // Scroll indicator animation
        gsap.fromTo('.scroll-indicator',
            {
                opacity: 0,
                y: 20
            },
            {
                opacity: 1,
                y: 0,
                duration: 0.8,
                delay: 2,
                ease: "power2.out"
            }
        );
    }

    setupServiceAnimations() {
        // Service icons animation
        gsap.utils.toArray('.icon-3d').forEach((icon, index) => {
            gsap.fromTo(icon,
                {
                    rotationY: 180,
                    scale: 0
                },
                {
                    rotationY: 0,
                    scale: 1,
                    duration: 0.8,
                    delay: index * 0.1,
                    ease: "back.out(1.7)"
                }
            );
        });

        // Service features list animation
        gsap.utils.toArray('.service-features li').forEach((item, index) => {
            gsap.fromTo(item,
                {
                    opacity: 0,
                    x: -30
                },
                {
                    opacity: 1,
                    x: 0,
                    duration: 0.5,
                    delay: index * 0.1,
                    ease: "power2.out"
                }
            );
        });
    }

    setupPortfolioAnimations() {
        // Portfolio filter buttons animation
        gsap.fromTo('.filter-btn',
            {
                opacity: 0,
                y: 20
            },
            {
                opacity: 1,
                y: 0,
                duration: 0.6,
                stagger: 0.1,
                ease: "power2.out"
            }
        );

        // Portfolio overlay animation
        gsap.utils.toArray('.portfolio-item').forEach(item => {
            const overlay = item.querySelector('.portfolio-overlay');
            if (overlay) {
                gsap.set(overlay, { opacity: 0, scale: 0.8 });
                
                item.addEventListener('mouseenter', () => {
                    gsap.to(overlay, {
                        opacity: 1,
                        scale: 1,
                        duration: 0.3,
                        ease: "power2.out"
                    });
                });
                
                item.addEventListener('mouseleave', () => {
                    gsap.to(overlay, {
                        opacity: 0,
                        scale: 0.8,
                        duration: 0.3,
                        ease: "power2.out"
                    });
                });
            }
        });
    }

    setupContactAnimations() {
        // Contact form animation
        gsap.fromTo('.contact-form',
            {
                opacity: 0,
                y: 50,
                rotationY: 15
            },
            {
                opacity: 1,
                y: 0,
                rotationY: 0,
                duration: 1,
                ease: "power2.out"
            }
        );

        // Contact info items animation
        gsap.utils.toArray('.contact-item').forEach((item, index) => {
            gsap.fromTo(item,
                {
                    opacity: 0,
                    x: -30
                },
                {
                    opacity: 1,
                    x: 0,
                    duration: 0.6,
                    delay: index * 0.1,
                    ease: "power2.out"
                }
            );
        });

        // Form input focus animations
        gsap.utils.toArray('.form-group input, .form-group textarea, .form-group select').forEach(input => {
            input.addEventListener('focus', () => {
                gsap.to(input, {
                    scale: 1.02,
                    duration: 0.2,
                    ease: "power2.out"
                });
            });
            
            input.addEventListener('blur', () => {
                gsap.to(input, {
                    scale: 1,
                    duration: 0.2,
                    ease: "power2.out"
                });
            });
        });
    }

    setupParallaxEffects() {
        if (typeof ScrollTrigger === 'undefined') return;

        // Parallax effect for hero background
        gsap.to('.hero-background', {
            yPercent: -50,
            ease: "none",
            scrollTrigger: {
                trigger: '.hero-section',
                start: "top bottom",
                end: "bottom top",
                scrub: true
            }
        });

        // Parallax effect for floating elements
        gsap.utils.toArray('.floating-card').forEach((card, index) => {
            gsap.to(card, {
                y: (index + 1) * 20,
                ease: "none",
                scrollTrigger: {
                    trigger: '.hero-section',
                    start: "top bottom",
                    end: "bottom top",
                    scrub: true
                }
            });
        });

        // Parallax effect for service cards
        gsap.utils.toArray('.service-card').forEach((card, index) => {
            gsap.to(card, {
                y: (index % 2 === 0 ? 1 : -1) * 30,
                ease: "none",
                scrollTrigger: {
                    trigger: '.services-section',
                    start: "top bottom",
                    end: "bottom top",
                    scrub: true
                }
            });
        });
    }

    setupMouseEffects() {
        // Mouse follow effect for floating elements
        gsap.utils.toArray('.floating-card').forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 20;
                const rotateY = (centerX - x) / 20;
                
                gsap.to(card, {
                    rotationX: rotateX,
                    rotationY: rotateY,
                    duration: 0.3,
                    ease: "power2.out"
                });
            });
            
            card.addEventListener('mouseleave', () => {
                gsap.to(card, {
                    rotationX: 0,
                    rotationY: 0,
                    duration: 0.5,
                    ease: "elastic.out(1, 0.3)"
                });
            });
        });

        // Mouse follow effect for service cards
        gsap.utils.toArray('.service-card').forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 30;
                const rotateY = (centerX - x) / 30;
                
                gsap.to(card, {
                    rotationX: rotateX,
                    rotationY: rotateY,
                    scale: 1.02,
                    duration: 0.3,
                    ease: "power2.out"
                });
            });
            
            card.addEventListener('mouseleave', () => {
                gsap.to(card, {
                    rotationX: 0,
                    rotationY: 0,
                    scale: 1,
                    duration: 0.5,
                    ease: "elastic.out(1, 0.3)"
                });
            });
        });
    }

    // Counter animation
    animateCounter(element, target, duration = 2) {
        const start = 0;
        const increment = target / (duration * 60); // 60 FPS
        
        gsap.to({}, {
            duration: duration,
            onUpdate: function() {
                const current = Math.min(this.progress * target, target);
                element.textContent = Math.floor(current) + '+';
            },
            ease: "power2.out"
        });
    }

    // Typing effect animation
    createTypingEffect(element, text, speed = 100) {
        let i = 0;
        element.textContent = '';
        
        const typeWriter = () => {
            if (i < text.length) {
                element.textContent += text.charAt(i);
                i++;
                setTimeout(typeWriter, speed);
            }
        };
        
        typeWriter();
    }

    // Morphing shape animation
    createMorphingShape(element, shapes, duration = 3) {
        const tl = gsap.timeline({ repeat: -1 });
        
        shapes.forEach((shape, index) => {
            tl.to(element, {
                borderRadius: shape,
                duration: duration / shapes.length,
                ease: "power2.inOut"
            });
        });
        
        return tl;
    }

    // Floating animation
    createFloatingAnimation(element, distance = 20, duration = 2) {
        gsap.to(element, {
            y: -distance,
            duration: duration,
            ease: "power1.inOut",
            yoyo: true,
            repeat: -1
        });
    }

    // Pulse animation
    createPulseAnimation(element, scale = 1.1, duration = 1) {
        gsap.to(element, {
            scale: scale,
            duration: duration / 2,
            ease: "power2.inOut",
            yoyo: true,
            repeat: -1
        });
    }

    // Shake animation
    createShakeAnimation(element, intensity = 10, duration = 0.5) {
        gsap.to(element, {
            x: intensity,
            duration: duration / 4,
            ease: "power2.inOut",
            yoyo: true,
            repeat: 3
        });
    }

    // Bounce animation
    createBounceAnimation(element, height = 30, duration = 1) {
        gsap.to(element, {
            y: -height,
            duration: duration / 2,
            ease: "bounce.out",
            yoyo: true,
            repeat: 1
        });
    }

    // Fade in sequence
    fadeInSequence(elements, delay = 0.1) {
        gsap.fromTo(elements,
            {
                opacity: 0,
                y: 50
            },
            {
                opacity: 1,
                y: 0,
                duration: 0.6,
                stagger: delay,
                ease: "power2.out"
            }
        );
    }

    // Scale in sequence
    scaleInSequence(elements, delay = 0.1) {
        gsap.fromTo(elements,
            {
                opacity: 0,
                scale: 0
            },
            {
                opacity: 1,
                scale: 1,
                duration: 0.6,
                stagger: delay,
                ease: "back.out(1.7)"
            }
        );
    }

    // Rotate in sequence
    rotateInSequence(elements, delay = 0.1) {
        gsap.fromTo(elements,
            {
                opacity: 0,
                rotation: 180
            },
            {
                opacity: 1,
                rotation: 0,
                duration: 0.8,
                stagger: delay,
                ease: "back.out(1.7)"
            }
        );
    }

    // Cleanup method
    dispose() {
        if (typeof ScrollTrigger !== 'undefined') {
            ScrollTrigger.getAll().forEach(trigger => trigger.kill());
        }
    }
}

// Initialize animations when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.animationController = new AnimationController();
});

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = AnimationController;
}

