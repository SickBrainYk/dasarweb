// (File ini akan dimuat oleh footer.php)
document.addEventListener("DOMContentLoaded", function() {
    // Contoh: Validasi form registrasi
    const registerForm = document.querySelector('form[action="register_process.php"]');
    if (registerForm) {
        registerForm.addEventListener('submit', function(event) {
            const password = registerForm.querySelector('input[name="password"]').value;
            if (password.length < 6) {
                alert("Password minimal harus 6 karakter.");
                event.preventDefault(); // Mencegah form dikirim
            }
            // Tambahkan validasi lain (misal: konfirmasi password)
        });
    }
});