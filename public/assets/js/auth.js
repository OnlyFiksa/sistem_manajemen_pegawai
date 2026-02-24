// Fungsi untuk Toggle Visibility Password
document.addEventListener('DOMContentLoaded', function() {
    const togglePasswordBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('passwordInput');
    const iconSpan = togglePasswordBtn.querySelector('.material-symbols-outlined');

    if (togglePasswordBtn && passwordInput) {
        togglePasswordBtn.addEventListener('click', function() {
            // Cek tipe input saat ini
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Ubah icon
            iconSpan.textContent = type === 'password' ? 'visibility_off' : 'visibility';
        });
    }
});