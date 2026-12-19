(function () {
  const M = window.MINCITY || {};
  let pendingPurchase = null;

  function $(id) { return document.getElementById(id); }

  // ---------- Mobile menu ----------
  window.toggleMobileMenu = function (forceClose) {
    const menu = $('mobile-menu');
    const icon = $('mobile-menu-icon');
    if (!menu) return;
    const isHidden = menu.classList.contains('hidden');
    if (forceClose || !isHidden) {
      menu.classList.add('hidden');
      if (icon) { icon.classList.remove('fa-xmark'); icon.classList.add('fa-bars'); }
    } else {
      menu.classList.remove('hidden');
      if (icon) { icon.classList.remove('fa-bars'); icon.classList.add('fa-xmark'); }
    }
  };

  // ---------- Modals ----------
  function getModalElements() {
    return {
      overlay: $('modal-overlay'),
      auth: $('auth-modal'),
      checkout: $('checkout-modal'),
      policy: $('policy-modal'),
    };
  }

  window.openModal = function (modalWrapper) {
    const m = getModalElements();
    if (!m.overlay || !modalWrapper) return;
    const card = modalWrapper.querySelector('.modal-card');
    m.overlay.classList.remove('hidden');
    modalWrapper.classList.remove('hidden');
    modalWrapper.classList.add('flex');
    void modalWrapper.offsetWidth;
    m.overlay.classList.remove('opacity-0');
    m.overlay.classList.add('opacity-100');
    if (card) { card.classList.remove('opacity-0', 'scale-95'); card.classList.add('opacity-100', 'scale-100'); }
  };

  window.closeModals = function () {
    const m = getModalElements();
    if (m.overlay) { m.overlay.classList.remove('opacity-100'); m.overlay.classList.add('opacity-0'); }
    [m.auth, m.checkout, m.policy].forEach(w => {
      if (!w) return;
      const card = w.querySelector('.modal-card');
      if (card) { card.classList.remove('opacity-100', 'scale-100'); card.classList.add('opacity-0', 'scale-95'); }
    });
    setTimeout(() => {
      if (m.overlay) m.overlay.classList.add('hidden');
      [m.auth, m.checkout, m.policy].forEach(w => { if (w) { w.classList.add('hidden'); w.classList.remove('flex'); } });
      resetCheckout();
    }, 300);
  };

  function resetCheckout() {
    const form = $('checkout-form');
    const loading = $('payment-loading');
    const success = $('payment-success');
    const err = $('checkout-error');
    if (form) { form.style.display = 'block'; form.reset(); }
    if (loading) loading.style.display = 'none';
    if (success) success.style.display = 'none';
    if (err) { err.classList.add('hidden'); err.textContent = ''; }
  }

  window.openAuthModal = function () {
    const intended = $('auth-intended');
    if (intended) intended.value = pendingPurchase ? 'checkout' : '';
    window.openModal($('auth-modal'));
  };

  // ---------- Purchase / Checkout ----------
  window.requestPurchase = function (code) {
    const item = (M.catalog || {})[code];
    if (!item) return;
    if (M.isLoggedIn) {
      openCheckout(item);
    } else {
      pendingPurchase = item;
      sessionStorage.setItem('pendingPurchaseCode', code);
      window.openAuthModal();
    }
  };

  function openCheckout(item) {
    resetCheckout();
    $('checkout-item-code').value = item.code;
    $('checkout-item-name').innerText = item.name;
    $('checkout-item-price').innerText = 'Rp ' + Number(item.price).toLocaleString('id-ID');
    $('checkout-name').value = (M.client && M.client.name) || '';
    $('checkout-email').value = (M.client && M.client.email) || '';
    const wa = $('checkout-whatsapp');
    if (wa) wa.value = (M.client && M.client.whatsapp) || '';

    const rdmFields = $('rdm-fields');
    const isRdm = !!item.is_rdm;
    rdmFields.classList.toggle('hidden', !isRdm);
    ['input-subdomain','input-nsm','input-npsn','input-token'].forEach(id => {
      const el = $(id);
      if (el) { el.required = isRdm; if (!isRdm) el.value = ''; }
    });

    window.openModal($('checkout-modal'));
  }

  window.submitOrder = async function (e) {
    e.preventDefault();
    const form = $('checkout-form');
    const loading = $('payment-loading');
    const success = $('payment-success');
    const errBox = $('checkout-error');
    errBox.classList.add('hidden');
    errBox.textContent = '';

    const code = $('checkout-item-code').value;
    const item = (M.catalog || {})[code];
    if (!item) return;

    form.style.display = 'none';
    loading.style.display = 'flex';

    const payload = {
      item_code: code,
      customer_name: $('checkout-name').value,
      customer_email: $('checkout-email').value,
      customer_whatsapp: $('checkout-whatsapp').value.trim(),
      subdomain: $('input-subdomain').value.trim().toLowerCase(),
      nsm: $('input-nsm').value.trim(),
      npsn: $('input-npsn').value.trim(),
      rdm_token: $('input-token').value.trim(),
    };

    try {
      const res = await fetch(M.routes.orderStore, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': M.csrf,
        },
        body: JSON.stringify(payload),
      });

      const data = await res.json().catch(() => ({}));
      if (!res.ok) {
        let msg = data.message || 'Gagal menyimpan pesanan.';
        if (data.errors) {
          msg = Object.values(data.errors).flat().join(' ');
        }
        throw new Error(msg);
      }

      loading.style.display = 'none';
      success.style.display = 'flex';
      $('success-invoice-id').innerText = 'No. Invoice: ' + data.invoice_id;
      const payBtn = $('pay-link-btn');
      const finishUrl = function (result) {
        const id = (result && result.order_id) || data.invoice_id;
        return M.routes.ordersFinish + '?order_id=' + encodeURIComponent(id);
      };
      if (data.snap_token && window.snap) {
        payBtn.href = data.payment_url || M.routes.clientDashboard;
        payBtn.innerHTML = '<span>Bayar Sekarang</span> <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>';
        window.snap.pay(data.snap_token, {
          onSuccess: function (result) { window.location.href = finishUrl(result); },
          onPending: function (result) { window.location.href = finishUrl(result); },
          onError: function (result) {
            errBox.textContent = 'Pembayaran gagal. Silakan coba lagi atau hubungi admin.';
            errBox.classList.remove('hidden');
          },
          onClose: function () {
            // User closed the payment popup; order remains in client area.
          }
        });
      } else if (data.payment_url) {
        payBtn.href = data.payment_url;
        payBtn.innerHTML = '<span>Buka Link Midtrans</span> <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>';
        window.open(data.payment_url, '_blank');
      } else if (data.whatsapp_url) {
        payBtn.href = data.whatsapp_url;
        payBtn.innerHTML = '<i class="fa-brands fa-whatsapp"></i> <span>Konfirmasi via WhatsApp</span>';
      } else {
        payBtn.href = M.routes.clientDashboard;
        payBtn.innerHTML = '<span>Buka Client Area</span>';
      }
      sessionStorage.removeItem('pendingPurchaseCode');
    } catch (err) {
      loading.style.display = 'none';
      form.style.display = 'block';
      errBox.textContent = err.message || 'Terjadi kesalahan.';
      errBox.classList.remove('hidden');
    }
  };

  // ---------- Policy ----------
  window.openPolicy = function (type) {
    const titleEl = $('policy-modal-title');
    const contentEl = $('policy-modal-content');
    if (!titleEl || !contentEl) return;
    const policies = {
      tnc: {
        title: 'Syarat & Ketentuan (Terms & Conditions)',
        html: `
          <p>Selamat datang di <strong>Mincity Cloud (https://mincity.my.id)</strong>. Dengan mengakses dan menggunakan layanan kami, Anda menyetujui syarat dan ketentuan berikut:</p>
          <ul class="list-disc pl-5 space-y-2">
            <li><strong>Ruang Lingkup Layanan:</strong> Mincity Cloud (dikelola oleh Syamsudiah Syakir, S.Pd.) menyediakan layanan <em>cloud hosting</em> khusus aplikasi Rapor Digital Madrasah (RDM) Kemenag pada subdomain <code>*.mincity.my.id</code>, pembuatan website madrasah, serta penjualan produk pembelajaran digital.</li>
            <li><strong>Kewajiban Pengguna:</strong> Pihak Madrasah atau pengguna bertanggung jawab penuh atas keakuratan data (NSM, NPSN, Token RDM) dan legalitas data yang diunggah ke dalam server. Dilarang menggunakan layanan untuk aktivitas ilegal, spam, atau penyebaran malware.</li>
            <li><strong>Pembayaran &amp; Aktivasi:</strong> Pembayaran dilakukan secara penuh di muka melalui payment gateway resmi (Midtrans) atau konfirmasi transfer sebelum layanan diaktifkan.</li>
            <li><strong>Masa Aktif &amp; Perpanjangan:</strong> Layanan hosting RDM berlaku selama 1 (satu) tahun sejak diaktifkan dan dapat diperpanjang sebelum masa aktif berakhir.</li>
          </ul>`
      },
      privacy: {
        title: 'Kebijakan Privasi (Privacy Policy)',
        html: `
          <p><strong>Mincity Cloud (mincity.my.id)</strong> berkomitmen penuh menjaga kerahasiaan dan keamanan data institusi pendidikan Anda:</p>
          <ul class="list-disc pl-5 space-y-2">
            <li><strong>Data yang Dikumpulkan:</strong> Kami mengumpulkan nama madrasah/pengelola, alamat email, nomor WhatsApp, NSM, NPSN, dan Token RDM semata-mata untuk keperluan instalasi server, penagihan, dan dukungan teknis.</li>
            <li><strong>Keamanan Data RDM:</strong> Seluruh database nilai siswa dan administrasi madrasah disimpan pada server terenkripsi dengan pencadangan berkala (<em>Daily Backup</em>).</li>
            <li><strong>Larangan Pembagian Data:</strong> Kami tidak pernah menjual, menyewakan, atau membagikan data sekolah maupun data siswa kepada pihak ketiga mana pun tanpa izin tertulis dari pihak madrasah, kecuali diwajibkan oleh peraturan perundang-undangan.</li>
          </ul>`
      },
      refund: {
        title: 'Kebijakan Pengembalian Dana (Refund Policy)',
        html: `
          <p>Berikut adalah ketentuan pembatalan dan pengembalian dana pada layanan <strong>Mincity Cloud (mincity.my.id)</strong>:</p>
          <ul class="list-disc pl-5 space-y-2">
            <li><strong>Layanan Hosting RDM &amp; Website:</strong> Pengajuan <em>refund</em> dapat dilakukan maksimal <strong>7 hari kalender</strong> setelah aktivasi apabila terjadi kegagalan teknis server dari pihak Mincity Cloud yang tidak dapat diperbaiki.</li>
            <li><strong>Produk Digital Pembelajaran:</strong> Pembelian modul, template, atau source code yang sudah berhasil diakses/diunduh bersifat final dan tidak dapat di-<em>refund</em>. Jika file mengalami kerusakan, kami menjamin penggantian file hingga berfungsi normal.</li>
            <li><strong>Kontak Bantuan:</strong> Permohonan dukungan teknis atau klaim dapat diajukan melalui email <strong>admin@mincity.my.id</strong> atau WhatsApp <strong>082293017952</strong> (Jl. Manggis Kel. Tanete, Bulukumba, Sulsel).</li>
          </ul>`
      }
    };
    const selected = policies[type] || policies.tnc;
    titleEl.innerText = selected.title;
    contentEl.innerHTML = selected.html;
    window.openModal($('policy-modal'));
  };

  // ---------- WA & Toast ----------
  window.toggleWaChat = function () {
    const chatWin = $('wa-chat-window');
    if (!chatWin) return;
    const isHidden = chatWin.classList.contains('hidden');
    if (isHidden) {
      chatWin.classList.remove('hidden');
      void chatWin.offsetWidth;
      chatWin.classList.remove('opacity-0', 'scale-95');
      chatWin.classList.add('opacity-100', 'scale-100');
    } else {
      chatWin.classList.remove('opacity-100', 'scale-100');
      chatWin.classList.add('opacity-0', 'scale-95');
      setTimeout(() => chatWin.classList.add('hidden'), 250);
    }
  };

  window.sendWaMessage = function (text) {
    const phone = (M.brand && M.brand.whatsapp) || '6282293017952';
    const url = 'https://wa.me/' + phone + '?text=' + encodeURIComponent(text);
    window.open(url, '_blank');
  };

  window.handleCustomWaChat = function (e) {
    e.preventDefault();
    const input = $('wa-custom-input');
    if (!input || !input.value.trim()) return;
    window.sendWaMessage(input.value.trim());
    input.value = '';
  };

  window.showToast = function (message) {
    const toast = $('toast-notification');
    const msgEl = $('toast-message');
    if (!toast || !msgEl) return;
    msgEl.innerText = message;
    toast.classList.remove('translate-y-16', 'opacity-0');
    toast.classList.add('translate-y-0', 'opacity-100');
    setTimeout(() => {
      toast.classList.remove('translate-y-0', 'opacity-100');
      toast.classList.add('translate-y-16', 'opacity-0');
    }, 2800);
  };

  window.copyText = function (text, label) {
    label = label || 'Teks';
    const temp = document.createElement('textarea');
    temp.value = text;
    document.body.appendChild(temp);
    temp.select();
    try { document.execCommand('copy'); window.showToast(label + ' berhasil disalin!'); } catch (err) { console.error(err); }
    document.body.removeChild(temp);
  };

  // ---------- Init ----------
  document.addEventListener('DOMContentLoaded', function () {
    const overlay = $('modal-overlay');
    if (overlay) overlay.addEventListener('click', window.closeModals);

    // Flash messages
    if (M.flash && M.flash.status) window.showToast(M.flash.status);
    if (M.flash && M.flash.error) window.showToast(M.flash.error);
    if (M.flash && M.flash.showAuth) window.openAuthModal();

    // Resume pending purchase after login redirect
    const pendingCode = sessionStorage.getItem('pendingPurchaseCode');
    if (M.isLoggedIn && pendingCode && M.catalog && M.catalog[pendingCode]) {
      // small delay to let layout settle
      setTimeout(() => { window.requestPurchase(pendingCode); }, 250);
    }
  });
})();

// ---------- Admin sidebar toggle ----------
window.toggleAdminSidebar = function () {
  const sidebar = document.getElementById('admin-sidebar');
  const collapsed = document.getElementById('admin-sidebar-collapsed');
  if (!sidebar || !collapsed) return;
  const isHidden = sidebar.classList.contains('hidden');
  if (isHidden) {
    sidebar.classList.remove('hidden');
    collapsed.classList.add('hidden');
    localStorage.setItem('adminSidebarHidden', '0');
  } else {
    sidebar.classList.add('hidden');
    collapsed.classList.remove('hidden');
    localStorage.setItem('adminSidebarHidden', '1');
  }
};

document.addEventListener('DOMContentLoaded', function () {
  const sidebar = document.getElementById('admin-sidebar');
  const collapsed = document.getElementById('admin-sidebar-collapsed');
  if (sidebar && collapsed && localStorage.getItem('adminSidebarHidden') === '1') {
    sidebar.classList.add('hidden');
    collapsed.classList.remove('hidden');
  }
});
