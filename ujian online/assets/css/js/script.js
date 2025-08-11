// Script ini untuk menampilkan konfirmasi saat logout, validasi form, atau interaksi sederhana lainnya

// Fungsi konfirmasi saat logout
function confirmLogout() {
    return confirm("Apakah Anda yakin ingin logout?");
}

// Validasi sederhana form pendaftaran
function validateRegisterForm() {
    const name = document.getElementById("nama").value;
    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("konfirmasi_password").value;

    if (name === "" || email === "" || password === "" || confirmPassword === "") {
        alert("Semua field harus diisi!");
        return false;
    }

    if (password !== confirmPassword) {
        alert("Password dan konfirmasi tidak sama!");
        return false;
    }

    return true;
}

// Validasi form login
function validateLoginForm() {
    const username = document.getElementById("username").value;
    const password = document.getElementById("password").value;

    if (username === "" || password === "") {
        alert("Username dan password wajib diisi!");
        return false;
    }

    return true;
}
