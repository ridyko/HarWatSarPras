document.addEventListener('DOMContentLoaded', () => {
    console.log('Harwat Sarpras Dashboard Loaded Successfully');
    
    // Add hover effect sounds or interactions here
    const cards = document.querySelectorAll('.category-card, .stat-card');
    
    cards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            // Animation logic if needed
        });
    });
    
    // Search functionality placeholder
    const searchInput = document.querySelector('.search-box input');
    if (searchInput) {
        searchInput.addEventListener('keyup', (e) => {
            console.log('Searching for:', e.target.value);
        });
    }
});
