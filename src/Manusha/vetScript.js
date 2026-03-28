
// Basic Hover Effect for Cards
const cards = document.querySelectorAll('.card');

cards.forEach(card => {
    card.addEventListener('mouseenter', () => {
        card.style.transform = 'scale(1.05)';
    });

    card.addEventListener('mouseleave', () => {
        card.style.transform = 'scale(1)';
    });
});

// Fade-in Effect for Cards on Page Load
window.addEventListener('load', () => {
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        card.style.opacity = 0; 
        setTimeout(() => {
            card.style.opacity = 1; 
            card.style.transition = 'opacity 0.5s ease-in'; 
        }, index * 300); 
    });
});
