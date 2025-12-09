document.addEventListener('DOMContentLoaded', () => {
    const dayHeaders = document.querySelectorAll('.day-header');
    dayHeaders.forEach(header => {
        header.addEventListener('click', () => {
            const content = header.nextElementSibling;
            content.style.display = (content.style.display === 'block' || content.style.display === '') ? 'none' : 'block';
        });
    });
});
