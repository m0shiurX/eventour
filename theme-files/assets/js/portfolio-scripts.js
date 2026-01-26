/**
 * Portfolio Events - Scroll Animations and Interactions
 * Intersection Observer for reveal animations on scroll
 */

document.addEventListener('DOMContentLoaded', function () {
    // Intersection Observer for scroll animations
    const revealElements = document.querySelectorAll('.reveal:not(.active)');

    const revealCallback = (entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
            }
        });
    };

    const revealOptions = {
        threshold: 0.1,
        rootMargin: "0px 0px -50px 0px"
    };

    const revealObserver = new IntersectionObserver(revealCallback, revealOptions);

    revealElements.forEach(el => revealObserver.observe(el));

    // Smooth scroll for scroll indicator and anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });

    // ==========================================
    // LIGHTBOX IMPLEMENTATION
    // ==========================================
    const galleryItems = document.querySelectorAll('.gallery-item-compact');

    if (galleryItems.length > 0 && window.portfolioGalleryImages) {

        // Create Lightbox DOM
        const lightbox = document.createElement('div');
        lightbox.className = 'portfolio-lightbox';
        lightbox.innerHTML = `
            <button class="portfolio-lightbox-close">&times;</button>
            <button class="portfolio-lightbox-nav portfolio-lightbox-prev">&#10094;</button>
            <div class="portfolio-lightbox-content">
                <img src="" class="portfolio-lightbox-image" alt="Gallery Image">
            </div>
            <button class="portfolio-lightbox-nav portfolio-lightbox-next">&#10095;</button>
            <div class="portfolio-lightbox-counter"></div>
        `;
        document.body.appendChild(lightbox);

        const lbImage = lightbox.querySelector('.portfolio-lightbox-image');
        const lbCounter = lightbox.querySelector('.portfolio-lightbox-counter');
        const lbClose = lightbox.querySelector('.portfolio-lightbox-close');
        const lbPrev = lightbox.querySelector('.portfolio-lightbox-prev');
        const lbNext = lightbox.querySelector('.portfolio-lightbox-next');

        let currentIndex = 0;
        const totalImages = window.portfolioGalleryImages.length;

        // Open Lightbox
        window.openLightbox = function (index) {
            currentIndex = index;
            updateLightbox();
            lightbox.classList.add('active');
            document.body.style.overflow = 'hidden'; // Prevent scrolling
        };

        // Close Lightbox
        function closeLightbox() {
            lightbox.classList.remove('active');
            document.body.style.overflow = '';
        }

        lbClose.addEventListener('click', closeLightbox);

        // Close on clicking outside image
        lightbox.addEventListener('click', function (e) {
            if (e.target === lightbox || e.target.classList.contains('portfolio-lightbox-content')) {
                closeLightbox();
            }
        });

        // Update Image
        function updateLightbox() {
            if (window.portfolioGalleryImages[currentIndex]) {
                lbImage.src = window.portfolioGalleryImages[currentIndex].src;
                lbCounter.textContent = `${currentIndex + 1} / ${totalImages}`;
            }
        }

        // Navigation
        function showNext() {
            currentIndex = (currentIndex + 1) % totalImages;
            updateLightbox();
        }

        function showPrev() {
            currentIndex = (currentIndex - 1 + totalImages) % totalImages;
            updateLightbox();
        }

        lbNext.addEventListener('click', function (e) {
            e.stopPropagation();
            showNext();
        });

        lbPrev.addEventListener('click', function (e) {
            e.stopPropagation();
            showPrev();
        });

        // Keyboard Navigation
        document.addEventListener('keydown', function (e) {
            if (!lightbox.classList.contains('active')) return;

            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowRight') showNext();
            if (e.key === 'ArrowLeft') showPrev();
        });

        // Attach click listeners to gallery items
        galleryItems.forEach((item, index) => {
            item.addEventListener('click', () => {
                // If it's the "more" button, open the first hidden image (index 4) if available, 
                // but usually user expects to start from the one they clicked. 
                // If they click the 4th item (index 3), it opens image 3. 
                // Then they can navigate to 4, 5, 6...
                window.openLightbox(index);
            });
        });
    }

});