
document.addEventListener('DOMContentLoaded', function () {

    // =====================================================
    // JUMLAH MENU
    // =====================================================

    const minusButton = document.getElementById('minusButton');
    const plusButton = document.getElementById('plusButton');
    const quantityElement = document.getElementById('quantity');

    let quantity = 1;

    if (minusButton) {
        minusButton.addEventListener('click', function () {

            if (quantity > 1) {
                quantity--;
                quantityElement.textContent = quantity;
            }

        });
    }

    if (plusButton) {
        plusButton.addEventListener('click', function () {

            quantity++;
            quantityElement.textContent = quantity;

        });
    }


    // =====================================================
    // PILIHAN VARIASI
    // =====================================================

    const tasteOptions = document.querySelectorAll('.taste-option');

    tasteOptions.forEach(function (option) {

        option.addEventListener('click', function () {

            const group = this.dataset.group;

            if (!group) {
                return;
            }

            document.querySelectorAll(
                `.taste-option[data-group="${group}"]`
            ).forEach(function (item) {

                item.classList.remove('active');

            });

            this.classList.add('active');

        });

    });


    // =====================================================
    // TAMBAH KE KERANJANG
    // =====================================================

    const orderButton = document.getElementById('detailOrderButton');

    const cartCount = document.getElementById('cartCount');

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');


    if (orderButton) {

        orderButton.addEventListener('click', async function () {

            const menuId = this.dataset.menuId;

            if (!menuId) {
                alert('Menu tidak ditemukan.');
                return;
            }

            if (!csrfToken) {
                alert('Token keamanan tidak ditemukan.');
                return;
            }

            // Ambil semua variasi yang dipilih
            const variasi = {};

            document.querySelectorAll('.taste-option.active')
                .forEach(function (option) {

                    const group = option.dataset.group;

                    const value = option.dataset.value;

                    if (group && value) {
                        variasi[group] = value;
                    }

                });


            // Ambil catatan pelanggan
            const catatanElement = document.getElementById('catatan');

            const catatan = catatanElement
                ? catatanElement.value.trim()
                : '';


            const originalContent = this.innerHTML;

            this.disabled = true;


            try {

                const response = await fetch('/keranjang/tambah', {

                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },

                    body: JSON.stringify({

                        menu_id: menuId,

                        jumlah: quantity,

                        variasi: variasi,

                        catatan: catatan

                    })

                });


                const data = await response.json();


                if (!response.ok || !data.success) {

                    throw new Error(
                        data.message ||
                        'Menu gagal ditambahkan ke keranjang.'
                    );

                }


                // Perbarui jumlah keranjang
                if (cartCount) {

                    cartCount.textContent = data.jumlah;

                }


                // Tampilan berhasil
                this.innerHTML = `
                    <span>✓</span>
                    <span>Berhasil Ditambahkan</span>
                `;

                this.classList.add('added');


                setTimeout(() => {

                    this.innerHTML = originalContent;

                    this.classList.remove('added');

                    this.disabled = false;

                }, 1000);


            } catch (error) {

                console.error('Error keranjang:', error);

                alert(
                    error.message ||
                    'Menu gagal ditambahkan ke keranjang.'
                );

                this.disabled = false;

            }

        });

    }


    // =====================================================
    // TOMBOL KERANJANG
    // =====================================================

    const cartButton = document.getElementById('cartButton');


    if (cartButton) {

        cartButton.addEventListener('click', function () {

            const jumlah = parseInt(
                cartCount?.textContent || '0',
                10
            );


            if (jumlah <= 0) {

                alert('Keranjang masih kosong.');

                return;

            }


            window.location.href = '/ringkasan-pesanan';

        });

    }

});