document.querySelectorAll('[data-confirm]').forEach((element) => {
    element.addEventListener('click', (event) => {
        if (!confirm('Yakin ingin menghapus data ini?')) event.preventDefault();
    });
});
