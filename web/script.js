// ============================================
// MENU TOGGLE FOR MOBILE
// ============================================
let menuIcon = document.querySelector('#menu-icon');
let navbar = document.querySelector('.navbar');

if (menuIcon && navbar) {
    menuIcon.onclick = () => {
        menuIcon.classList.toggle('bx-x');
        navbar.classList.toggle('active');
    };
}

// ============================================
// SMOOTH SCROLLING FOR NAVIGATION LINKS
// ============================================
let sections = document.querySelectorAll('section');
let navLinks = document.querySelectorAll('header nav a');

window.onscroll = () => {
    sections.forEach(sec => {
        let top = window.scrollY;
        let offset = sec.offsetTop - 150;
        let height = sec.offsetHeight;
        let id = sec.getAttribute('id');

        if (top >= offset && top < offset + height) {
            navLinks.forEach(link => {
                link.classList.remove('active');
                document.querySelector('header nav a[href*=' + id + ']')?.classList.add('active');
            });
        }
    });

    // Sticky Header
    let header = document.querySelector('.header');
    if (header) {
        header.classList.toggle('sticky', window.scrollY > 100);
    }

    // Close mobile menu when scrolling
    if (menuIcon && navbar) {
        menuIcon.classList.remove('bx-x');
        navbar.classList.remove('active');
    }
};

// ============================================
// SCROLL REVEAL ANIMATION
// ============================================
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observe all sections for scroll animations
document.addEventListener('DOMContentLoaded', () => {
    const animateElements = document.querySelectorAll('.home-content, .home-img, .timeline-item, .services-box, .testimonial-item');
    
    animateElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(50px)';
        el.style.transition = 'all 0.8s ease-in-out';
        observer.observe(el);
    });
});

// ============================================
// CONTACT FORM VALIDATION & SUBMISSION
// ============================================
const contactForm = document.querySelector('.contact form');

if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form inputs
        const fullName = this.querySelector('input[placeholder="Full Name"]');
        const email = this.querySelector('input[placeholder="Email Address"]');
        const phone = this.querySelector('input[placeholder="Phone Number"]');
        const subject = this.querySelector('input[placeholder="Email Subject"]');
        const message = this.querySelector('textarea');
        
        // Validation
        let isValid = true;
        let errorMessage = '';
        
        if (fullName && fullName.value.trim() === '') {
            errorMessage += 'Please enter your full name.\n';
            isValid = false;
        }
        
        if (email && !validateEmail(email.value)) {
            errorMessage += 'Please enter a valid email address.\n';
            isValid = false;
        }
        
        if (phone && phone.value.trim().length < 10) {
            errorMessage += 'Please enter a valid phone number.\n';
            isValid = false;
        }
        
        if (subject && subject.value.trim() === '') {
            errorMessage += 'Please enter a subject.\n';
            isValid = false;
        }
        
        if (message && message.value.trim().length < 10) {
            errorMessage += 'Please enter a message (at least 10 characters).\n';
            isValid = false;
        }
        
        if (!isValid) {
            alert(errorMessage);
            return;
        }
        
        // Success message
        alert('Thank you for your message! I will get back to you soon.');
        this.reset();
    });
}

// Email validation helper function
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// ============================================
// TYPING ANIMATION ENHANCEMENT
// ============================================
const textAnimation = document.querySelector('.text-animation span');
if (textAnimation) {
    const words = ['Frontend Designer', 'Web Designer', 'UI / UX Designer', 'Web Developer', 'Software Tester'];
    let wordIndex = 0;
    let charIndex = 0;
    let isDeleting = false;
    let typeSpeed = 150;
    
    function type() {
        const currentWord = words[wordIndex];
        
        if (isDeleting) {
            textAnimation.textContent = currentWord.substring(0, charIndex - 1);
            charIndex--;
            typeSpeed = 50;
        } else {
            textAnimation.textContent = currentWord.substring(0, charIndex + 1);
            charIndex++;
            typeSpeed = 150;
        }
        
        if (!isDeleting && charIndex === currentWord.length) {
            typeSpeed = 2000;
            isDeleting = true;
        } else if (isDeleting && charIndex === 0) {
            isDeleting = false;
            wordIndex = (wordIndex + 1) % words.length;
            typeSpeed = 500;
        }
        
        setTimeout(type, typeSpeed);
    }
    
    // Uncomment to enable custom typing animation (replace CSS animation)
    // type();
}

// ============================================
// DYNAMIC YEAR IN FOOTER
// ============================================
const copyrightElement = document.querySelector('.footer .copyright');
if (copyrightElement) {
    const currentYear = new Date().getFullYear();
    copyrightElement.innerHTML = `Copyright &copy; ${currentYear} by Your Name | All Rights Reserved.`;
}

// ============================================
// SMOOTH SCROLL FOR ANCHOR LINKS
// ============================================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
            
            // Close mobile menu if open
            if (menuIcon && navbar) {
                menuIcon.classList.remove('bx-x');
                navbar.classList.remove('active');
            }
        }
    });
});

// ============================================
// SERVICES BOX HOVER EFFECTS ENHANCEMENT
// ============================================
const servicesBoxes = document.querySelectorAll('.services-box');
servicesBoxes.forEach(box => {
    box.addEventListener('mouseenter', function() {
        this.style.transform = 'scale(1.05) translateY(-10px)';
    });
    
    box.addEventListener('mouseleave', function() {
        this.style.transform = 'scale(1) translateY(0)';
    });
});

// ============================================
// TIMELINE ITEMS ANIMATION
// ============================================
const timelineItems = document.querySelectorAll('.timeline-item');
timelineItems.forEach((item, index) => {
    item.style.animationDelay = `${index * 0.2}s`;
});

// ============================================
// TESTIMONIALS CAROUSEL (Optional Enhancement)
// ============================================
const testimonialItems = document.querySelectorAll('.testimonial-item');
let currentTestimonial = 0;

function rotateTestimonials() {
    testimonialItems.forEach((item, index) => {
        item.style.opacity = index === currentTestimonial ? '1' : '0.5';
        item.style.transform = index === currentTestimonial ? 'scale(1.05)' : 'scale(1)';
    });
    
    currentTestimonial = (currentTestimonial + 1) % testimonialItems.length;
}

// Uncomment to enable automatic testimonial rotation
// setInterval(rotateTestimonials, 5000);

// ============================================
// LOADING ANIMATION
// ============================================
window.addEventListener('load', () => {
    document.body.style.opacity = '0';
    setTimeout(() => {
        document.body.style.transition = 'opacity 0.5s ease-in-out';
        document.body.style.opacity = '1';
    }, 100);
});

// ============================================
// PARALLAX EFFECT FOR HOME IMAGE
// ============================================
const homeImg = document.querySelector('.home-img img');
if (homeImg) {
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const parallax = scrolled * 0.3;
        homeImg.style.transform = `translateY(${parallax}px)`;
    });
}

// ============================================
// BUTTON RIPPLE EFFECT
// ============================================
const buttons = document.querySelectorAll('.btn');
buttons.forEach(button => {
    button.addEventListener('click', function(e) {
        const ripple = document.createElement('span');
        const rect = this.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.classList.add('ripple');
        
        this.appendChild(ripple);
        
        setTimeout(() => {
            ripple.remove();
        }, 600);
    });
});

// Add ripple effect CSS
const style = document.createElement('style');
style.textContent = `
    .btn {
        position: relative;
        overflow: hidden;
    }
    .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.6);
        transform: scale(0);
        animation: ripple-animation 0.6s ease-out;
    }
    @keyframes ripple-animation {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// ============================================
// CONSOLE MESSAGE
// ============================================
console.log('%c👋 Welcome to my Portfolio! ', 'background: #00ffee; color: #000; font-size: 20px; padding: 10px;');
console.log('%cDeveloped with ❤️', 'font-size: 14px; color: #00ffee;');