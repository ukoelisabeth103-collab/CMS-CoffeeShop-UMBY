<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee Shop Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-stone-50 font-sans text-stone-800 min-h-screen flex flex-col justify-between">

    <nav class="bg-stone-900 text-stone-200 px-6 py-4 flex flex-wrap justify-between items-center shadow-lg sticky top-0 z-40 border-b border-stone-800">
        <div onclick="pindahHalaman('menu')" class="flex items-center space-x-2 text-xl font-bold text-amber-500 cursor-pointer select-none">
            <i class="fa-solid fa-mug-hot"></i>
            <span>Coffee Shop</span>
        </div>
        <div class="flex space-x-6 text-sm font-medium mt-2 sm:mt-0 items-center">
            <button onclick="pindahHalaman('menu')" class="hover:text-amber-500 transition cursor-pointer"><i class="fa-solid fa-house mr-1"></i> Home</button>
            <button onclick="pindahHalaman('menu')" class="hover:text-amber-500 transition cursor-pointer"><i class="fa-solid fa-utensils mr-1"></i> Menu</button>
            
            <button onclick="bukaKeranjang()" class="relative hover:text-amber-500 transition cursor-pointer">
                <i class="fa-solid fa-shopping-cart mr-1"></i> Keranjang
                <span id="badge-keranjang" class="absolute -top-2 -right-3 bg-red-600 text-white text-[10px] px-1.5 py-0.5 rounded-full font-bold">0</span>
            </button>

            <button onclick="pindahHalaman('about')" class="hover:text-amber-500 transition cursor-pointer"><i class="fa-solid fa-circle-info mr-1"></i> About</button>
            <button onclick="pindahHalaman('contact')" class="hover:text-amber-500 transition cursor-pointer"><i class="fa-solid fa-envelope mr-1"></i> Contact</button>
            
            <span class="opacity-50">|</span>
            <button onclick="pindahHalaman('admin')" class="text-amber-400 hover:text-amber-300 font-semibold transition cursor-pointer">
                <i class="fa-solid fa-gauge mr-1"></i> Dashboard Admin
            </button>
        </div>
    </nav>

    <main class="flex-1 w-full">

        <div id="halaman-menu" class="space-y-12">
            
            <div class="relative bg-stone-900 text-white py-24 px-8 md:px-16 flex flex-col md:flex-row items-center justify-between gap-8 overflow-hidden shadow-inner">
                <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#f59e0b_1px,transparent_1px)] [background-size:16px_16px]"></div>
                
                <div class="max-w-xl space-y-6 relative z-10 text-center md:text-left">
                    <span class="bg-amber-500/20 text-amber-400 border border-amber-500/30 text-xs px-3 py-1 rounded-full font-bold tracking-wider uppercase">Premium Coffee Experience</span>
                    <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight leading-tight text-amber-100">
                        Selamat Datang di <span class="text-amber-500">Coffee Shop</span>
                    </h1>
                    <p class="text-stone-300 text-base md:text-lg leading-relaxed">
                        Nikmati kopi terbaik dengan cita rasa premium. Diramu dari biji kopi pilihan nusantara, disangrai dengan presisi, dan disajikan dengan penuh cinta oleh barista berpengalaman kami.
                    </p>
                    <div class="pt-2 flex flex-wrap justify-center md:justify-start gap-4">
                        <a href="#daftar-menu-section" class="bg-amber-600 hover:bg-amber-700 text-white font-semibold px-6 py-3 rounded-lg shadow transition transform hover:-translate-y-0.5 text-sm">
                            <i class="fa-solid fa-list mr-2"></i>Lihat Menu Kopi
                        </a>
                    </div>
                </div>

                <div class="w-full max-w-sm md:max-w-md relative z-10">
                    <div class="absolute inset-0 bg-amber-500 rounded-full blur-3xl opacity-20 transform -translate-x-4 -translate-y-4"></div>
                    <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=600&q=80" alt="Premium Coffee" class="w-full h-72 md:h-80 object-cover rounded-2xl shadow-2xl border-4 border-stone-800">
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-8 grid grid-cols-1 sm:grid-cols-3 gap-6 text-center">
                <div class="bg-white p-5 rounded-xl border border-stone-200/60 shadow-sm space-y-2">
                    <i class="fa-solid fa-seedling text-3xl text-amber-600"></i>
                    <h4 class="font-bold text-stone-800">Biji Kopi Pilihan</h4>
                    <p class="text-xs text-stone-500">100% menggunakan biji kopi arabika & robusta lokal organik terbaik.</p>
                </div>
                <div class="bg-white p-5 rounded-xl border border-stone-200/60 shadow-sm space-y-2">
                    <i class="fa-solid fa-fire text-3xl text-amber-600"></i>
                    <h4 class="font-bold text-stone-800">Dipanggang Segar</h4>
                    <p class="text-xs text-stone-500">Proses roasting berkala demi menjaga kesegaran minyak alami kopi.</p>
                </div>
                <div class="bg-white p-5 rounded-xl border border-stone-200/60 shadow-sm space-y-2">
                    <i class="fa-solid fa-bolt text-3xl text-amber-600"></i>
                    <h4 class="font-bold text-stone-800">Pelayanan Kilat</h4>
                    <p class="text-xs text-stone-500">Pesanan diracik cepat dan dikemas rapi tanpa mengurangi kualitas.</p>
                </div>
            </div>

            <div id="daftar-menu-section" class="max-w-7xl mx-auto px-8 pb-12 space-y-6">
                <h2 class="text-2xl font-bold text-stone-700 tracking-wide border-b pb-2"><i class="fa-solid fa-list text-amber-600 mr-2"></i>Daftar Menu Coffee Shop</h2>
                <div id="container-menu" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    </div>
            </div>
        </div>

        <div id="halaman-about" class="hidden max-w-2xl mx-auto text-center py-20 px-8 space-y-4">
            <h2 class="text-3xl font-bold text-stone-800"><i class="fa-solid fa-store text-amber-600 mr-2"></i>Tentang Coffee Shop</h2>
            <p class="text-stone-600 leading-relaxed text-base">Kami menyajikan biji kopi pilihan terbaik dari petani lokal Indonesia dengan metode pemanggangan sempurna untuk menghasilkan cita rasa espresso yang kaya dan autentik sejak tahun 2026.</p>
        </div>

        <div id="halaman-contact" class="hidden max-w-md mx-auto py-20 px-8 space-y-6">
            <h2 class="text-2xl font-bold text-stone-800 text-center"><i class="fa-solid fa-paper-plane text-amber-600 mr-2"></i>Hubungi Kami</h2>
            <div class="bg-white p-6 rounded-xl shadow border border-stone-200 space-y-4">
                <p class="flex items-center"><i class="fa-solid fa-phone text-amber-600 w-8 text-lg"></i> <span>+62 812-3456-7890</span></p>
                <p class="flex items-center"><i class="fa-solid fa-envelope text-amber-600 w-8 text-lg"></i> <span>hello@coffeeshop.com</span></p>
                <p class="flex items-center"><i class="fa-solid fa-location-dot text-amber-600 w-8 text-lg"></i> <span>Jl. Coffee No.123, Jakarta</span></p>
            </div>
        </div>

        <div id="halaman-admin" class="hidden max-w-7xl mx-auto p-8 space-y-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-2xl border border-stone-200/80 shadow-sm">
                <div>
                    <h2 class="text-2xl font-extrabold text-stone-800 tracking-tight"><i class="fa-solid fa-shield-halved mr-2 text-amber-600"></i>Panel Manajemen Admin</h2>
                    <p class="text-xs text-stone-500 mt-1">Kelola menu, perbarui harga, dan unggah produk kopi terbaru Anda.</p>
                </div>
                <button onclick="pindahHalaman('menu')" class="bg-stone-800 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-amber-600 hover:shadow-md transition duration-200 cursor-pointer flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke Toko
                </button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm h-fit space-y-5">
                    <div class="border-b pb-3">
                        <h3 class="text-lg font-bold text-stone-800 flex items-center gap-2"><i class="fa-solid fa-circle-plus text-amber-600"></i>Tambah Menu Baru</h3>
                    </div>
                    <form id="form-tambah-menu" onsubmit="tambahMenuBaru(event)" class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-stone-600 uppercase tracking-wider mb-1">Nama Kopi / Menu</label>
                            <input type="text" id="menu-nama" required class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent text-sm" placeholder="Contoh: Caramel Macchiato">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-600 uppercase tracking-wider mb-1">Deskripsi Singkat</label>
                            <textarea id="menu-deskripsi" required rows="2" class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent text-sm" placeholder="Contoh: Espresso racikan susu karamel..."></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-600 uppercase tracking-wider mb-1">Harga Menu (Rp)</label>
                            <input type="number" id="menu-harga" required class="w-full px-3.5 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent text-sm" placeholder="Contoh: 26000">
                        </div>
                        
                        <div>
                            <label class="block text-xs font-bold text-stone-600 uppercase tracking-wider mb-1">Foto Menu Kopi</label>
                            <div class="mt-1 flex flex-col items-center justify-center px-6 pt-5 pb-6 border-2 border-stone-300 border-dashed rounded-xl bg-stone-50 hover:bg-stone-100/50 transition relative">
                                <div class="space-y-1 text-center" id="upload-placeholder">
                                    <i class="fa-solid fa-cloud-arrow-up text-3xl text-stone-400 mb-2 block"></i>
                                    <div class="flex text-sm text-stone-600 justify-center">
                                        <label for="menu-gambar-file" class="relative cursor-pointer bg-white rounded-md font-semibold text-amber-600 hover:text-amber-700">
                                            <span>Pilih File Foto</span>
                                            <input id="menu-gambar-file" type="file" accept="image/*" class="sr-only" onchange="previewImage(event)">
                                        </label>
                                    </div>
                                    <p class="text-[10px] text-stone-400">PNG, JPG, JPEG otomatis dikompresi</p>
                                </div>
                                <img id="preview-img" class="hidden w-full h-32 object-cover rounded-lg shadow-inner mb-2">
                                <button type="button" id="btn-hapus-foto" onclick="resetFotoInput()" class="hidden absolute top-2 right-2 bg-red-100 text-red-600 p-1 rounded-full text-xs hover:bg-red-200">
                                    <i class="fa-solid fa-circle-xmark"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-amber-600 text-white font-semibold py-3 rounded-xl hover:bg-amber-700 hover:shadow-lg transition duration-200 shadow-sm cursor-pointer text-sm">
                            <i class="fa-solid fa-save mr-1"></i> Simpan & Publikasikan
                        </button>
                    </form>
                </div>

                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden flex flex-col">
                        <div class="bg-stone-50 border-b border-stone-200 px-5 py-4 flex justify-between items-center">
                            <span class="font-bold text-stone-800 text-sm">Daftar Aktif Menu Saat Ini</span>
                            <span class="bg-amber-100 text-amber-800 font-bold px-2.5 py-0.5 rounded-full text-xs" id="total-menu-badge">0 Menu</span>
                        </div>
                        <div class="overflow-x-auto max-h-72 overflow-y-auto">
                            <table class="w-full text-left border-collapse text-sm">
                                <thead>
                                    <tr class="bg-stone-100/50 border-b border-stone-200 text-stone-500 font-bold text-xs uppercase tracking-wider sticky top-0 bg-stone-50 z-10">
                                        <th class="p-4 pl-6">Detail Produk</th>
                                        <th class="p-4">Harga Bersih</th>
                                        <th class="p-4 text-center">Tindakan</th>
                                    </tr>
                                </thead>
                                <tbody id="tabel-admin-menu" class="divide-y divide-stone-100">
                                    </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden flex flex-col">
                        <div class="bg-stone-50 border-b border-stone-200 px-5 py-4 flex justify-between items-center">
                            <span class="font-bold text-stone-800 text-sm"><i class="fa-solid fa-clock-rotate-left text-amber-600 mr-2"></i>Riwayat Pesanan Masuk</span>
                            <button onclick="bersihkanRiwayat()" class="text-xs text-red-500 hover:text-red-700 font-semibold cursor-pointer">
                                <i class="fa-solid fa-trash mr-1"></i> Bersihkan Log
                            </button>
                        </div>
                        <div class="overflow-x-auto max-h-60 overflow-y-auto">
                            <table class="w-full text-left border-collapse text-sm">
                                <thead>
                                    <tr class="bg-stone-100/50 border-b border-stone-200 text-stone-500 font-bold text-xs uppercase tracking-wider sticky top-0 bg-stone-50 z-10">
                                        <th class="p-4 pl-6">Waktu</th>
                                        <th class="p-4">Item Pesanan</th>
                                        <th class="p-4">Total</th>
                                    </tr>
                                </thead>
                                <tbody id="tabel-riwayat-pesanan" class="divide-y divide-stone-100 text-xs">
                                    </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <div id="modal-keranjang" class="hidden fixed inset-0 bg-black/60 backdrop-blur-xs flex items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[80vh]">
            <div class="bg-stone-900 text-white px-5 py-4 flex justify-between items-center">
                <h3 class="font-bold text-lg"><i class="fa-solid fa-shopping-basket text-amber-500 mr-2"></i>Keranjang Belanja</h3>
                <button onclick="tutupKeranjang()" class="text-stone-400 hover:text-white cursor-pointer"><i class="fa-solid fa-xmark text-xl"></i></button>
            </div>
            <div id="list-item-keranjang" class="p-5 overflow-y-auto space-y-3 flex-1">
                </div>
            <div class="p-5 border-t border-stone-100 bg-stone-50 space-y-3">
                <div class="flex justify-between font-bold text-base text-stone-900">
                    <span>Total Pembayaran:</span>
                    <span id="total-harga-keranjang">Rp 0</span>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <button onclick="tutupKeranjang()" class="w-full border border-stone-300 rounded-xl py-2.5 text-stone-600 font-medium hover:bg-stone-100 transition cursor-pointer text-sm">Kembali</button>
                    <button onclick="checkoutSelesai()" class="w-full bg-emerald-600 text-white rounded-xl py-2.5 font-medium hover:bg-emerald-700 transition cursor-pointer text-sm">Selesaikan Order</button>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-stone-900 text-stone-500 text-center py-6 text-xs border-t border-stone-800 mt-12">
        <p class="font-semibold text-stone-400 text-sm mb-1">Coffee Shop Management System</p>
        <p class="mb-2">Jl. Coffee No.123 • Jakarta</p>
        <p>&copy; 2026 Coffee Shop. All rights reserved.</p>
    </footer>

    <script>
        const GAMBAR_DEFAULT = "https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=500&q=80";
        let stringGambarBase64 = ""; 

        let daftarMenu = JSON.parse(localStorage.getItem('coffee_menu_data')) || [
            { id: 1, nama: 'Espresso', deskripsi: 'Kopi Espresso murni kental', harga: 20000, gambar: 'https://images.unsplash.com/photo-1510707577719-ae7c14805e3a?w=500&q=80' },
            { id: 2, nama: 'Cappuccino', deskripsi: 'Espresso dengan susu dan foam tebal', harga: 25000, gambar: 'https://images.unsplash.com/photo-1534778101976-62847782c213?w=500&q=80' },
            { id: 3, nama: 'Cafe Latte', deskripsi: 'Espresso dengan susu hangat dan sedikit foam', harga: 25000, gambar: 'https://images.unsplash.com/photo-1541167760496-1628856ab772?w=500&q=80' },
            { id: 4, nama: 'Americano', deskripsi: 'Espresso kental dicampur air panas segar', harga: 22000, gambar: 'https://images.unsplash.com/photo-1551046713-247000af434d?w=500&q=80' },
            { id: 5, nama: 'Mocha', deskripsi: 'Perpaduan espresso kental dan sirup cokelat premium', harga: 28000, gambar: 'https://images.unsplash.com/photo-1578314675249-a6910f80cc4e?w=500&q=80' }
        ];

        let dataKeranjang = JSON.parse(localStorage.getItem('coffee_cart_data')) || [];
        let riwayatPesanan = JSON.parse(localStorage.getItem('coffee_order_history')) || [];

        // Membaca & Mengompresi File Upload Otomatis via Canvas HTML5
        function previewImage(event) {
            const file = event.target.files[0];
            if (file) {
                if (!file.type.startsWith('image/')) {
                    alert('File yang dipilih harus berupa gambar!');
                    return;
                }
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = new Image();
                    img.src = e.target.result;
                    img.onload = function() {
                        const canvas = document.createElement('canvas');
                        const ctx = canvas.getContext('2d');
                        const MAX_WIDTH = 400; // Dikompresi agar ukuran file sangat kecil & muat di localStorage
                        let width = img.width;
                        let height = img.height;
                        
                        if (width > MAX_WIDTH) {
                            height *= MAX_WIDTH / width;
                            width = MAX_WIDTH;
                        }
                        canvas.width = width;
                        canvas.height = height;
                        ctx.drawImage(img, 0, 0, width, height);
                        
                        stringGambarBase64 = canvas.toDataURL('image/jpeg', 0.7);
                        document.getElementById('preview-img').src = stringGambarBase64;
                        document.getElementById('preview-img').classList.remove('hidden');
                        document.getElementById('upload-placeholder').classList.add('hidden');
                        document.getElementById('btn-hapus-foto').classList.remove('hidden');
                    }
                }
                reader.readAsDataURL(file);
            }
        }

        function resetFotoInput() {
            stringGambarBase64 = "";
            document.getElementById('menu-gambar-file').value = "";
            document.getElementById('preview-img').classList.add('hidden');
            document.getElementById('upload-placeholder').classList.remove('hidden');
            document.getElementById('btn-hapus-foto').classList.add('hidden');
        }

        function pindahHalaman(namaHalaman) {
            document.getElementById('halaman-menu').classList.add('hidden');
            document.getElementById('halaman-about').classList.add('hidden');
            document.getElementById('halaman-contact').classList.add('hidden');
            document.getElementById('halaman-admin').classList.add('hidden');

            if (namaHalaman === 'menu') document.getElementById('halaman-menu').classList.remove('hidden');
            else if (namaHalaman === 'about') document.getElementById('halaman-about').classList.remove('hidden');
            else if (namaHalaman === 'contact') document.getElementById('halaman-contact').classList.remove('hidden');
            else if (namaHalaman === 'admin') document.getElementById('halaman-admin').classList.remove('hidden');
            
            window.scrollTo({ top: 0, behavior: 'smooth' });
            renderAplikasi();
        }

        function bukaKeranjang() {
            document.getElementById('modal-keranjang').classList.remove('hidden');
            renderKeranjang();
        }

        function tutupKeranjang() {
            document.getElementById('modal-keranjang').classList.add('hidden');
        }

        function tambahKeKeranjang(id) {
            const produkTerpilih = daftarMenu.find(m => m.id === id);
            const itemAda = dataKeranjang.find(k => k.id === id);

            if (itemAda) itemAda.qty += 1;
            else dataKeranjang.push({ ...produkTerpilih, qty: 1 });
            renderAplikasi();
        }

        function ubahQtyKeranjang(id, perubahan) {
            const item = dataKeranjang.find(k => k.id === id);
            if (item) {
                item.qty += perubahan;
                if (item.qty <= 0) dataKeranjang = dataKeranjang.filter(k => k.id !== id);
            }
            renderAplikasi();
            renderKeranjang();
        }

        function renderKeranjang() {
            const container = document.getElementById('list-item-keranjang');
            const totalHargaLabel = document.getElementById('total-harga-keranjang');

            if (dataKeranjang.length === 0) {
                container.innerHTML = `<div class="text-center text-stone-400 py-8 text-sm"><i class="fa-solid fa-basket-shopping text-3xl mb-2 block"></i>Keranjang anda kosong.</div>`;
                totalHargaLabel.innerText = "Rp 0";
                return;
            }

            container.innerHTML = dataKeranjang.map(item => `
                <div class="flex items-center justify-between border-b border-stone-100 pb-2 text-sm">
                    <div class="flex items-center space-x-3">
                        <img src="${item.gambar || GAMBAR_DEFAULT}" class="w-10 h-10 object-cover rounded-lg">
                        <div>
                            <p class="font-semibold text-stone-800">${item.nama}</p>
                            <p class="text-xs text-stone-500">Rp ${parseInt(item.harga).toLocaleString('id-ID')}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <button onclick="ubahQtyKeranjang(${item.id}, -1)" class="w-6 h-6 bg-stone-200 hover:bg-stone-300 rounded font-bold text-xs cursor-pointer transition">-</button>
                        <span class="font-bold text-xs w-5 text-center">${item.qty}</span>
                        <button onclick="ubahQtyKeranjang(${item.id}, 1)" class="w-6 h-6 bg-stone-200 hover:bg-stone-300 rounded font-bold text-xs cursor-pointer transition">+</button>
                    </div>
                </div>
            `).join('');

            const total = dataKeranjang.reduce((acc, item) => acc + (item.harga * item.qty), 0);
            totalHargaLabel.innerText = `Rp ${total.toLocaleString('id-ID')}`;
        }

        function checkoutSelesai() {
            if (dataKeranjang.length === 0) return;

            const totalHarga = dataKeranjang.reduce((acc, item) => acc + (item.harga * item.qty), 0);
            const susunanItem = dataKeranjang.map(item => `${item.nama} (${item.qty}x)`).join(', ');
            const waktuSekarang = new Date().toLocaleString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });

            riwayatPesanan.unshift({ waktu: waktuSekarang, items: susunanItem, total: totalHarga });
            localStorage.setItem('coffee_order_history', JSON.stringify(riwayatPesanan));

            alert("Terima kasih! Pesanan kopi Anda berhasil dicatat dan sedang diproses.");
            dataKeranjang = [];
            tutupKeranjang();
            renderAplikasi();
        }

        function bersihkanRiwayat() {
            if (confirm("Hapus semua riwayat transaksi?")) {
                riwayatPesanan = [];
                localStorage.removeItem('coffee_order_history');
                renderAplikasi();
            }
        }

        function renderAplikasi() {
            localStorage.setItem('coffee_menu_data', JSON.stringify(daftarMenu));
            localStorage.setItem('coffee_cart_data', JSON.stringify(dataKeranjang));

            const totalItemDiKeranjang = dataKeranjang.reduce((acc, item) => acc + item.qty, 0);
            const badge = document.getElementById('badge-keranjang');
            if(badge) badge.innerText = totalItemDiKeranjang;

            const badgeTotalMenu = document.getElementById('total-menu-badge');
            if(badgeTotalMenu) badgeTotalMenu.innerText = `${daftarMenu.length} Menu`;

            const containerMenu = document.getElementById('container-menu');
            if (containerMenu) {
                containerMenu.innerHTML = daftarMenu.map(menu => `
                    <div class="bg-white rounded-2xl shadow-sm border border-stone-200/80 overflow-hidden flex flex-col justify-between hover:shadow-md transition duration-200">
                        <div>
                            <div class="h-48 overflow-hidden bg-stone-100">
                                <img src="${menu.gambar || GAMBAR_DEFAULT}" alt="${menu.nama}" class="w-full h-full object-cover">
                            </div>
                            <div class="p-4 space-y-1.5">
                                <h3 class="font-bold text-base text-stone-900">${menu.nama}</h3>
                                <p class="text-xs text-stone-500 line-clamp-2 leading-relaxed">${menu.deskripsi}</p>
                                <p class="text-emerald-600 font-bold text-sm pt-1">Rp ${parseInt(menu.harga).toLocaleString('id-ID')}</p>
                            </div>
                        </div>
                        <div class="p-4 pt-0">
                            <button onclick="tambahKeKeranjang(${menu.id})" class="w-full bg-stone-800 hover:bg-amber-600 text-white text-xs font-bold py-2.5 rounded-xl transition duration-200 cursor-pointer">
                                <i class="fa-solid fa-plus mr-1"></i> Tambah Ke Keranjang
                            </button>
                        </div>
                    </div>
                `).join('');
            }

            const tabelAdmin = document.getElementById('tabel-admin-menu');
            if (tabelAdmin) {
                if (daftarMenu.length === 0) {
                    tabelAdmin.innerHTML = `<tr><td colspan="3" class="text-center p-8 text-stone-400 text-xs">Belum ada menu terdaftar.</td></tr>`;
                } else {
                    tabelAdmin.innerHTML = daftarMenu.map(menu => `
                        <tr class="hover:bg-stone-50/80 transition text-stone-700">
                            <td class="p-4 pl-6 font-medium flex items-center space-x-3">
                                <img src="${menu.gambar || GAMBAR_DEFAULT}" class="w-12 h-12 object-cover rounded-xl border border-stone-200 shadow-xs">
                                <div>
                                    <p class="font-bold text-stone-900">${menu.nama}</p>
                                    <p class="text-[11px] text-stone-400 line-clamp-1 max-w-xs">${menu.deskripsi}</p>
                                </div>
                            </td>
                            <td class="p-4 font-semibold text-stone-800">Rp ${parseInt(menu.harga).toLocaleString('id-ID')}</td>
                            <td class="p-4 text-center">
                                <button onclick="hapusMenu(${menu.id})" class="bg-red-50 hover:bg-red-100 text-red-500 hover:text-red-700 p-2 rounded-xl transition cursor-pointer">
                                    <i class="fa-solid fa-trash-can text-sm"></i>
                                </button>
                            </td>
                        </tr>
                    `).join('');
                }
            }

            const tabelRiwayat = document.getElementById('tabel-riwayat-pesanan');
            if (tabelRiwayat) {
                if (riwayatPesanan.length === 0) {
                    tabelRiwayat.innerHTML = `<tr><td colspan="3" class="text-center p-4 text-stone-400">Belum ada transaksi masuk.</td></tr>`;
                } else {
                    tabelRiwayat.innerHTML = riwayatPesanan.map(order => `
                        <tr class="hover:bg-stone-50/50 transition text-stone-600">
                            <td class="p-4 pl-6 font-medium text-stone-400">${order.waktu}</td>
                            <td class="p-4 font-semibold text-stone-800">${order.items}</td>
                            <td class="p-4 font-bold text-emerald-600">Rp ${order.total.toLocaleString('id-ID')}</td>
                        </tr>
                    `).join('');
                }
            }
        }

        function tambahMenuBaru(event) {
            event.preventDefault();
            const nama = document.getElementById('menu-nama').value;
            const deskripsi = document.getElementById('menu-deskripsi').value;
            const harga = parseInt(document.getElementById('menu-harga').value);
            let gambar = stringGambarBase64 || GAMBAR_DEFAULT;

            const menuBaru = { id: Date.now(), nama, deskripsi, harga, gambar };
            daftarMenu.push(menuBaru);
            
            document.getElementById('form-tambah-menu').reset();
            resetFotoInput();
            alert(`Sukses! Menu "${nama}" berhasil dipublikasikan.`);
            renderAplikasi();
        }

        function hapusMenu(id) {
            if (confirm("Apakah Anda yakin ingin menghapus menu kopi ini?")) {
                daftarMenu = daftarMenu.filter(item => item.id !== id);
                dataKeranjang = dataKeranjang.filter(item => item.id !== id);
                renderAplikasi();
            }
        }

        document.addEventListener("DOMContentLoaded", function() {
            renderAplikasi();
        });
    </script>
</body>
</html>