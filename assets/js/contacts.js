// Contacts Page JavaScript - Enhanced HCI Interactions

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all contact page functionality
    initializeContactPage();
});

function initializeContactPage() {
    // Add smooth scrolling for anchor links
    addSmoothScrolling();
    
    // Initialize intersection observer for animations
    initializeAnimations();
    
    // Add keyboard navigation support
    addKeyboardNavigation();
    
    // Add touch support for mobile devices
    addTouchSupport();
    
    // Initialize social media card interactions
    initializeSocialCards();
    
    // Add contact link functionality
    initializeContactLinks();
}

function addSmoothScrolling() {
    // Smooth scrolling for internal links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

function initializeAnimations() {
    // Intersection Observer for scroll-triggered animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observe elements for animation
    document.querySelectorAll('.contact-info-card, .social-card, .quick-contact-item').forEach(el => {
        observer.observe(el);
    });
}

function addKeyboardNavigation() {
    // Enhanced keyboard navigation for social cards
    document.querySelectorAll('.social-card').forEach((card, index) => {
        card.setAttribute('tabindex', '0');
        
        card.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.click();
            }
        });
        
        card.addEventListener('focus', function() {
            this.style.outline = '3px solid #f28f16';
            this.style.outlineOffset = '2px';
        });
        
        card.addEventListener('blur', function() {
            this.style.outline = '';
            this.style.outlineOffset = '';
        });
    });
}

function addTouchSupport() {
    // Touch-friendly interactions for mobile devices
    let touchStartY = 0;
    let touchEndY = 0;
    
    document.addEventListener('touchstart', function(e) {
        touchStartY = e.changedTouches[0].screenY;
    });
    
    document.addEventListener('touchend', function(e) {
        touchEndY = e.changedTouches[0].screenY;
        handleSwipe();
    });
    
    function handleSwipe() {
        const swipeThreshold = 50;
        const diff = touchStartY - touchEndY;
        
        if (Math.abs(diff) > swipeThreshold) {
            // Add visual feedback for swipe gestures
            const direction = diff > 0 ? 'up' : 'down';
            console.log(`Swipe detected: ${direction}`);
        }
    }
}

function initializeSocialCards() {
    // Enhanced social media card interactions
    document.querySelectorAll('.social-card').forEach(card => {
        let isFlipped = false;
        
        // Mouse interactions
        card.addEventListener('mouseenter', function() {
            if (!isFlipped) {
                this.querySelector('.social-card-inner').style.transform = 'rotateY(180deg)';
                isFlipped = true;
            }
        });
        
        card.addEventListener('mouseleave', function() {
            if (isFlipped) {
                this.querySelector('.social-card-inner').style.transform = 'rotateY(0deg)';
                isFlipped = false;
            }
        });
        
        // Touch interactions for mobile
        card.addEventListener('touchstart', function(e) {
            e.preventDefault();
            if (!isFlipped) {
                this.querySelector('.social-card-inner').style.transform = 'rotateY(180deg)';
                isFlipped = true;
            } else {
                this.querySelector('.social-card-inner').style.transform = 'rotateY(0deg)';
                isFlipped = false;
            }
        });
        
        // Click to flip (alternative interaction)
        card.addEventListener('click', function(e) {
            // Prevent default only if it's not a link
            if (!this.href || this.href === '#') {
                e.preventDefault();
                if (!isFlipped) {
                    this.querySelector('.social-card-inner').style.transform = 'rotateY(180deg)';
                    isFlipped = true;
                } else {
                    this.querySelector('.social-card-inner').style.transform = 'rotateY(0deg)';
                    isFlipped = false;
                }
            }
        });
    });
}

function initializeContactLinks() {
    // Enhanced contact link functionality
    document.querySelectorAll('.contact-link').forEach(link => {
        link.addEventListener('click', function(e) {
            // Add click feedback
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 150);
            
            // Track contact link clicks (for analytics)
            const linkType = this.href.includes('tel:') ? 'phone' : 'email';
            console.log(`Contact link clicked: ${linkType}`);
        });
    });
}

// Utility function for adding loading states
function addLoadingState(element) {
    element.classList.add('loading');
    element.setAttribute('aria-busy', 'true');
}

function removeLoadingState(element) {
    element.classList.remove('loading');
    element.setAttribute('aria-busy', 'false');
}

// Error handling for failed image loads
document.addEventListener('error', function(e) {
    if (e.target.tagName === 'IMG') {
        e.target.style.display = 'none';
        const fallback = document.createElement('div');
        fallback.className = 'image-fallback';
        fallback.innerHTML = '<i class="fas fa-image"></i>';
        e.target.parentNode.appendChild(fallback);
    }
}, true);

// Performance optimization: Lazy load images
function initializeLazyLoading() {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
            }
        });
    });

    document.querySelectorAll('img[data-src]').forEach(img => {
        imageObserver.observe(img);
    });
}

// Accessibility: Announce dynamic content changes
function announceToScreenReader(message) {
    const announcement = document.createElement('div');
    announcement.setAttribute('aria-live', 'polite');
    announcement.setAttribute('aria-atomic', 'true');
    announcement.className = 'sr-only';
    announcement.textContent = message;
    
    document.body.appendChild(announcement);
    
    setTimeout(() => {
        document.body.removeChild(announcement);
    }, 1000);
}

// Add CSS for screen reader only content
const style = document.createElement('style');
style.textContent = `
    .sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }
    
    .animate-in {
        animation: fadeInUp 0.6s ease forwards;
    }
    
    .loading {
        opacity: 0.7;
        pointer-events: none;
    }
    
    .image-fallback {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        background: #f7fafc;
        color: #a0aec0;
        font-size: 2rem;
    }
`;
document.head.appendChild(style);

// Initialize lazy loading when DOM is ready
document.addEventListener('DOMContentLoaded', initializeLazyLoading); 