document.querySelectorAll('.alert').forEach((notice) => {
    window.setTimeout(() => {
        notice.style.transition = 'opacity .3s ease';
        notice.style.opacity = '0';
        window.setTimeout(() => notice.remove(), 300);
    }, 4500);
});
