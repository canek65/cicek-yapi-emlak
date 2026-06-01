document.addEventListener('DOMContentLoaded', () => {
    const loginScreen = document.getElementById('login-screen');
    const adminContent = document.getElementById('admin-content');
    const loginBtn = document.getElementById('login-btn');
    const passInput = document.getElementById('admin-password');
    const ADMIN_PASS = 'ccan6556';

    // 1. OTURUM KONTROLÜ
    if (sessionStorage.getItem('isLoggedIn') === 'true') {
        showAdmin();
    } else {
        showLogin();
    }

    function showAdmin() {
        if(loginScreen) loginScreen.style.display = 'none';
        if(adminContent) adminContent.style.display = 'block';
        loadAdminListings(); // Admin panelindeyse ilanları yükle
    }

    function showLogin() {
        if(loginScreen) loginScreen.style.display = 'flex';
        if(adminContent) adminContent.style.display = 'none';
    }

    // 2. GİRİŞ BUTONU TETİKLEYİCİSİ
    loginBtn.addEventListener('click', () => {
        if (passInput.value === ADMIN_PASS) {
            sessionStorage.setItem('isLoggedIn', 'true');
            showAdmin();
        } else {
            alert('Hatalı Şifre!');
        }
    });

    // Enter tuşuyla girişi sağla
    passInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') loginBtn.click();
    });
});

// 3. İLANLARI LİSTELEME VE SİLME FONKSİYONLARI
async function loadAdminListings() {
    const adminContainer = document.getElementById('admin-listings');
    if(!adminContainer) return;

    try {
        const response = await fetch('get_listings.php');
        const listings = await response.json();

        if (!listings || listings.length === 0) {
            adminContainer.innerHTML = '<p style="padding:20px; color:#666;">Henüz eklenmiş bir ilan bulunmuyor.</p>';
            return;
        }

        adminContainer.innerHTML = listings.map(item => `
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px; border-bottom: 1px solid #eee; background: white; margin-bottom: 10px; border-radius: 12px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <img src="${item.image_url || 'https://via.placeholder.com/50'}" style="width:50px; height:50px; border-radius:8px; object-fit:cover;">
                    <div>
                        <strong style="display:block; color: #333;">${item.title}</strong>
                        <small style="color: #888;">${item.location} | ${new Intl.NumberFormat('tr-TR').format(item.price)} TL</small>
                    </div>
                </div>
                <button onclick="confirmDelete(${item.id})" style="background: #ff4757; color: white; border: none; padding: 8px 15px; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 0.8rem; transition: 0.3s;">SİL</button>
            </div>
        `).join('');
    } catch (error) {
        console.error('Liste yükleme hatası:', error);
        adminContainer.innerHTML = '<p>Liste yüklenirken bir hata oluştu.</p>';
    }
}

// Silme onayı
window.confirmDelete = (id) => {
    if (confirm('Bu ilanı kalıcı olarak silmek istediğinize emin misiniz? Bu işlem geri alınamaz.')) {
        window.location.href = `admin_ilan_sil.php?id=${id}`;
    }
};