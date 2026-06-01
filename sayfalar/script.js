// Ortak Navigasyon ve Sayfa Kontrolleri
document.addEventListener('DOMContentLoaded', () => {
    console.log('Çiçek Yapı & Gayrimenkul - Sistem Hazır');
    
    // Navbar scroll efekti
    const nav = document.querySelector('nav');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            nav.style.boxShadow = '0 10px 40px rgba(0,0,0,0.1)';
            nav.style.height = '70px';
        } else {
            nav.style.boxShadow = 'none';
            nav.style.height = '80px';
        }
    });
});
