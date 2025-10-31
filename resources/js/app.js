import './bootstrap';
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.blur-text').forEach(el => {
        const text = el.textContent;
        el.textContent = '';
        [...text].forEach((char, i) => {
            const span = document.createElement('span');
            span.textContent = char;
            span.style.opacity = 0;
            span.style.filter = 'blur(8px)';
            el.appendChild(span);
            setTimeout(() => {
                span.style.transition = 'all 0.3s ease';
                span.style.opacity = 1;
                span.style.filter = 'blur(0)';
            }, i * 100);
        });
    });
});

