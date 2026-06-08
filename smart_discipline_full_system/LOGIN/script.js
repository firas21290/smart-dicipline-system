/**
 * 1. Inisialisasi Google Sign-In saat halaman dimuat
 */
window.onload = function () {
    // Client ID yang kamu gunakan
    const clientID = "919122189244-e0aq83uv493pjuf1tioisaif00g949nl.apps.googleusercontent.com";
    
    google.accounts.id.initialize({
        client_id: clientID,
        callback: handleCredentialResponse,
        auto_select: false // PENTING: Agar tidak login otomatis setelah klik Logout
    });
    
    // Menghitung lebar tombol agar pas dengan desain kartu (card) kamu
    const cardElement = document.querySelector('.card');
    const dynamicWidth = cardElement ? cardElement.offsetWidth - 50 : 320;

    // Merender tombol Google (signin_with = "Masuk dengan Google")
    google.accounts.id.renderButton(
        document.getElementById("buttonDiv"),
        { 
            theme: "outline", 
            size: "large", 
            width: dynamicWidth, 
            text: "signin_with", 
            shape: "rectangular"
        } 
    );

    // Sinkronisasi: Pastikan form login muncul saat pertama kali buka
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('logout')) {
        const loginArea = document.getElementById("login-area");
        const profileArea = document.getElementById("profile");
        
        if (loginArea) loginArea.classList.remove("hidden");
        if (profileArea) profileArea.classList.add("hidden");
    }
};

/**
 * 2. Fungsi yang menangani respon dari Google setelah user memilih akun
 */
function handleCredentialResponse(response) {
    // Membaca data profil dari token yang dikirim Google
    const responsePayload = decodeJwtResponse(response.credential);

    // Sembunyikan form login dan tampilkan area profil secara visual
    const loginArea = document.getElementById("login-area");
    const profileArea = document.getElementById("profile");

    if (loginArea) loginArea.classList.add("hidden");
    if (profileArea) profileArea.classList.remove("hidden");

    // Masukkan data user ke dalam elemen HTML
    const userName = document.getElementById("userName");
    const userEmail = document.getElementById("userEmail");
    const userImg = document.getElementById("userImg");

    if (userName) userName.innerText = responsePayload.name;
    if (userEmail) userEmail.innerText = responsePayload.email;
    if (userImg && responsePayload.picture) {
        userImg.src = responsePayload.picture;
    }
}

/**
 * 3. Helper untuk mengubah token JWT dari Google menjadi objek data
 */
function decodeJwtResponse(token) {
    const base64Url = token.split('.')[1];
    const base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
    const jsonPayload = decodeURIComponent(window.atob(base64).split('').map(function(c) {
        return '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2);
    }).join(''));
    return JSON.parse(jsonPayload);
}