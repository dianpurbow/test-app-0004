console.log('App JavaScript Loaded');

// Tambahkan interaktivitas jika diperlukan
document.addEventListener('DOMContentLoaded', function() {
    // Contoh: Konfirmasi sebelum menghapus data
    const deleteForms = document.querySelectorAll('form.delete-form');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(event) {
            const confirmation = confirm('Apakah Anda yakin ingin menghapus data ini?');
            if (!confirmation) {
                event.preventDefault();
            }
        });
    });
});