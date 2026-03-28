//Refereces:https://www.youtube.com/watch?v=XtFlpgaLbZ4
document.addEventListener("DOMContentLoaded", function(){
    let currentSlide = 0;
    const slides = document.querySelectorAll('.carousel img');
    
    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.remove('active'); // Hide all images
            if (i === index) {
                slide.classList.add('active'); // Show the current image
            }
        });
    }
    
    function nextSlide() {
        currentSlide = (currentSlide + 1) % slides.length; // Move to the next slide
        showSlide(currentSlide);
    }
    
    function prevSlide() {
        currentSlide = (currentSlide - 1 + slides.length) % slides.length; // Move to the previous slide
        showSlide(currentSlide);
    }
    
    // Show the first slide by default
    showSlide(currentSlide);
    
    // Attach event listeners to buttons
    document.querySelector('.next').addEventListener('click', nextSlide);
    document.querySelector('.prev').addEventListener('click', prevSlide);
    });
    
