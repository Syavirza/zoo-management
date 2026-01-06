// JavaScript untuk interaksi
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts setelah 5 detik
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
    
    // Preview image saat upload
    const fotoInput = document.getElementById('foto');
    if(fotoInput) {
        fotoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if(file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Cek apakah sudah ada preview
                    let preview = document.getElementById('fotoPreview');
                    if(!preview) {
                        preview = document.createElement('img');
                        preview.id = 'fotoPreview';
                        preview.className = 'img-preview mt-2';
                        fotoInput.parentNode.appendChild(preview);
                    }
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    }
    
    // Set tanggal maksimum untuk input tanggal
    const dateInputs = document.querySelectorAll('input[type="date"]');
    const today = new Date().toISOString().split('T')[0];
    dateInputs.forEach(input => {
        if(!input.max) {
            input.max = today;
        }
    });
    
    // Konfirmasi sebelum hapus
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if(!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                e.preventDefault();
            }
        });
    });
});