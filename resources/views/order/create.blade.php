<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kopi PPKD Jakarta Pusat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    <style>
        body {
            background-color: #f5f6f8;
            font-family: Arial, Helvetica, sans-serif;
        }

        .product-item {
            cursor: pointer;
        }

        .product-card {
            border: none;
            border-radius: 15px;
            transition: 0.2s;
            overflow: hidden;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.10);
        }

        .product-image {
            height: 180px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 8px;
        }

        .product-image img {
            max-height: 100%;
            object-fit: contain;
            width: 100%;
        }

        .price {
            color: #ff00aa;
            font-weight: bold;
        }

        .cart-box {
            position: sticky;
            top: 20px;
        }

        .cart-item {
            border-bottom: 1px solid #eee;
            padding: 12px 0;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .quantity-btn {
            width: 30px;
            height: 30px;
            padding: 0;
            border-radius: 50%;
        }

        .total-price {
            font-size: 25px;
            font-weight: bold;
            color: #004cfe;
        }

        .payment-card {
            cursor: pointer;
            transition: all 0.2s;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <main class="col-lg-12 p-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-1">Point Of Sales</h3>
                    <p class="text-muted">POS - PPKD Jakarta Pusat Coffee Shop</p>
                </div>
                <button class="btn btn-dark" onclick="emptyCart()">Empty Cart</button>
            </div>
            <div class="row g-5 mb-5">
                <div class="col-md-4">
                    <div class="card shadow p-3">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-cart-fill" style="font-size: 2rem;"></i>
                            <div>
                                <small class="text-muted">Today's Transaction</small>
                                <h4 class="mb-0 fw-bold">10</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow p-3">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-credit-card-fill" style="font-size: 2rem;"></i>
                            <div>
                                <small class="text-muted">Today's Sales</small>
                                <h4 class="mb-0 fw-bold">10.000.000,-</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow p-3">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-clipboard2-check-fill" style="font-size: 2rem;"></i>
                            <div>
                                <small class="text-muted">Product Sold</small>
                                <h4 class="mb-0 fw-bold">100</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-md-7">
                                    <h5 class="fw-bold">Select Product</h5>
                                </div>
                                <div class="col-md-5">
                                    <input type="text" id="searchProduct" class="form-control"
                                        placeholder="Search Product..." onkeyup="searchProduct()">
                                </div>
                            </div>
                            <div class="mb-4">
                                <button class="btn btn-dark btn-sm me-1 category-btn active"
                                    onclick="filterCategory('all', this)" data-category="all">
                                    Semua
                                </button>
                                @foreach ($categories as $category)
                                    <button class="btn btn-outline-dark btn-sm me-1 category-btn"
                                        onclick="filterCategory('{{ $category->id }}', this)"
                                        data-category="{{ $category->id }}">
                                        {{ $category->name ?? '' }}
                                    </button>
                                @endforeach
                            </div>
                            <div class="row g-3" id="productList">
                                @foreach ($products as $product)
                                    <div class="col-md-4 col-sm-6 product-item"
                                        data-category="{{ $product->category_id }}" data-id="{{ $product->id }}"
                                        data-name="{{ $product->name }}" data-price="{{ $product->price }}"
                                        onclick="addToCart({{ $product->id }})">
                                        <div class="card product-card shadow h-100">
                                            <div class="product-image">
                                                <img src="{{ asset('storage/' . $product->photo) }}"
                                                    alt="{{ $product->name }}" class="w-100">
                                            </div>
                                            <div class="card-body">
                                                <span class="badge bg-light text-dark mb-2">
                                                    {{ $product->category->name ?? 'Uncategorized' }}
                                                </span>
                                                <h6 class="fw-bold">{{ $product->name ?? '' }}</h6>
                                                <span class="price">Rp
                                                    {{ number_format($product->price, 0, ',', '.') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card border-0 shadow cart-box">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <h5 class="fw-bold mb-0">
                                    <i class="bi bi-cart"></i> Cart
                                </h5>
                                <span class="badge bg-dark" id="cartCount">0</span>
                            </div>
                            <div class="mb-3" id="cartItems">
                                <div class="text-center text-muted py-5">
                                    <i class="bi bi-cart4 fs-1"></i>
                                    <p>Empty Cart</p>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Sub Total</span>
                                <strong id="subTotal">Rp 0</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Pajak (10%)</span>
                                <strong id="tax">Rp 0</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="fw-bold">Total</span>
                                <span class="total-price" id="total">Rp 0</span>
                            </div>
                            <button id="btnOpenPaymentModal" onclick="openModalPayment()"
                                class="btn btn-success w-100 py-3 mt-3">Payment</button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Payment Modal -->
    <div class="modal fade" id="paymentMethod" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="paymentMethodLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="paymentMethodLabel">Detail Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="customer_name" class="form-label fw-bold">Customer Name</label>
                        <input type="text" id="customer_name" class="form-control"
                            placeholder="Masukkan nama pelanggan">
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6 mb-1">
                            <strong class="bg-success p-2 text-white rounded" id="total-paid">Harga : Rp.0</strong>
                        </div>
                    </div>

                    <div class="row only-cash d-none align-items-center mt-3 mb-3">
                        <div class="col-lg-6">
                            <label for="cash_paid" class="form-label">Pembayaran Cash :</label>
                            <input type="number" id="cash_paid" step="any" min="0" class="form-control"
                                oninput="calculateChange()" placeholder="0">
                        </div>
                        <div class="col-lg-6">
                            <strong class="bg-primary p-2 text-white rounded" id="change-paid">
                                Kembalian : Rp.0
                            </strong>
                        </div>
                    </div>
                    <h5 class="mb-3 fw-semibold fs-6">Pilih Metode Pembayaran</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="w-100 card-payment">
                                <input type="radio" name="payment_method" value="cash"
                                    class="d-none payment-option">
                                <div class="card p-3 shadow-sm border payment-card text-center h-100">
                                    <h4 class="text-success fw-bold"><i class="bi bi-cash-stack me-1"></i>Cash</h4>
                                    <p class="text-muted small mb-0">Bayar Langsung di Kasir Secara Tunai</p>
                                </div>
                            </label>
                        </div>
                        <div class="col-md-6">
                            <label class="w-100 card-payment">
                                <input type="radio" name="payment_method" value="midtrans"
                                    class="d-none payment-option">
                                <div class="card p-3 shadow-sm border payment-card text-center h-100">
                                    <h4 class="text-primary fw-bold"><i class="bi bi-qr-code-scan me-1"></i>Online
                                    </h4>
                                    <p class="text-muted small mb-0">Pembayaran Online via QRIS / E-wallet</p>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" onclick="processPayment()" class="btn btn-primary">Pay Now</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.payment-option').forEach(input => {
            input.addEventListener('change', function() {
                document.querySelectorAll('.payment-card').forEach(card => card.classList.remove(
                    'border-success', 'border-primary', 'bg-light'));
                if (this.checked) {
                    const card = this.nextElementSibling;
                    card.classList.add(this.value === 'cash' ? 'border-success' : 'border-primary',
                        'bg-light');
                }
                const onlyCashBox = document.querySelector('.only-cash');
                if (this.value === 'cash') {
                    onlyCashBox.classList.remove('d-none');
                    document.getElementById('cash_paid').focus();
                } else {
                    onlyCashBox.classList.add('d-none');
                    document.getElementById('cash_paid').value = 0;
                }
            });
        });

        function calculateChange() {
            let subtotal = 0; // PERBAIKAN: Disamakan menjadi t kecil
            cart.forEach(function(item) {
                subtotal += Number(item.price) * Number(item.qty);
            });

            const tax = subtotal * 0.1;
            const totalAmount = subtotal + tax;

            const cashPaidInput = parseFloat(document.getElementById('cash_paid').value) || 0;
            const changeMoney = cashPaidInput - totalAmount;
            const changeElement = document.getElementById('change-paid');

            if (changeMoney < 0) {
                changeElement.innerText = `Kurang Rp. ${formatRupiah(Math.abs(changeMoney))}`;
                changeElement.classList.add('bg-danger');
                changeElement.classList.remove('bg-primary');
            } else {
                changeElement.innerText = `Kembali Rp. ${formatRupiah(changeMoney)}`;
                changeElement.classList.add('bg-primary');
                changeElement.classList.remove('bg-danger'); // PERBAIKAN: Mengganti add menjadi remove
            }

        }

        function openModalPayment() {
            if (cart.length === 0) {
                alert('Cart is Empty');
                return;
            }
            const modal = new bootstrap.Modal(document.getElementById('paymentMethod'));
            modal.show();
        }

        function filterCategory(categoryId, button) {
            const products = document.querySelectorAll('.product-item');
            products.forEach(function(product) {
                const categoryName = product.dataset.category;
                if (categoryId === 'all' || categoryName === String(categoryId)) {
                    product.style.display = "";
                } else {
                    product.style.display = 'none';
                }
            });

            document.querySelectorAll('.category-btn').forEach(function(btn) {
                btn.classList.remove('btn-dark', 'active');
                btn.classList.add('btn-outline-dark');
            });

            button.classList.remove('btn-outline-dark');
            button.classList.add('btn-dark', 'active');
        }

        let cart = [];

        function addToCart(productId) {
            const product = document.querySelector(`.product-item[data-id="${productId}"]`);
            if (!product) {
                alert('Product not found!');
                return;
            }

            const productName = product.dataset.name;
            const productPrice = Number(product.dataset.price);

            const existingItem = cart.find(item => Number(item.id) === Number(productId));

            if (existingItem) {
                existingItem.qty++;
            } else {
                cart.push({
                    id: productId,
                    name: productName,
                    price: productPrice,
                    qty: 1
                });
            }

            displayCart();
        }

        function displayCart() {
            const cartItems = document.getElementById('cartItems');
            cartItems.innerHTML = "";

            if (cart.length === 0) {
                cartItems.innerHTML = `
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-cart4 fs-1"></i>
                        <p>Empty Cart</p>
                    </div>
                `;
            } else {
                cart.forEach(function(item) {
                    cartItems.innerHTML += `
                        <div class="cart-item">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>${item.name}</strong>
                                    <div class="small text-muted">Rp ${formatRupiah(item.price)}</div>
                                </div>
                                <strong>Rp ${formatRupiah(item.price * item.qty)}</strong>
                            </div>
                            <div class="d-flex align-items-center mt-3 gap-1">
                                <button type="button" class="btn btn-outline-secondary quantity-btn" onclick="decreaseItem(${item.id})">-</button>
                                <span class="px-2">${item.qty}</span>
                                <button type="button" class="btn btn-outline-secondary quantity-btn" onclick="increaseItem(${item.id})">+</button>
                                <button type="button" class="btn btn-outline-danger btn-sm ms-auto" onclick="removeItem(${item.id})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    `;
                });
            }

            calculateCart();
        }

        function removeItem(productId) {
            cart = cart.filter(item => Number(item.id) !== Number(productId));
            displayCart();
        }

        function decreaseItem(productId) {
            const item = cart.find(item => Number(item.id) === Number(productId));
            if (item) {
                item.qty--;
                if (item.qty <= 0) {
                    removeItem(productId);
                    return;
                }
                displayCart();
            }
        }

        function increaseItem(productId) {
            const item = cart.find(item => Number(item.id) === Number(productId));
            if (item) {
                item.qty++;
                displayCart();
            }
        }

        function emptyCart() {
            cart = [];
            displayCart();
        }

        function calculateCart() {
            let subTotal = 0;
            let itemCount = 0;

            cart.forEach(function(item) {
                subTotal += Number(item.price) * Number(item.qty);
                itemCount += Number(item.qty);
            });

            const tax = subTotal * 0.10;
            const total = subTotal + tax;

            document.getElementById('subTotal').innerText = `Rp ${formatRupiah(subTotal)}`;
            document.getElementById('tax').innerText = `Rp ${formatRupiah(tax)}`;
            document.getElementById('total').innerText = `Rp ${formatRupiah(total)}`;
            document.getElementById('total-paid').innerText = `Rp ${formatRupiah(total)}`;
            document.getElementById('cartCount').innerText = itemCount;
        }

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID').format(number);
        }

        function searchProduct() {
            const search = document.getElementById('searchProduct').value.toLowerCase().trim();
            const products = document.querySelectorAll('.product-item');

            products.forEach(function(product) {
                const productName = product.dataset.name.toLowerCase();
                if (productName.includes(search)) {
                    product.style.display = "";
                } else {
                    product.style.display = "none";
                }
            });
        }

        async function processPayment() {
            if (cart.length === 0) {
                alert('Cart is Empty');
                return;
            }

            const selectedPayment = document.querySelector('input[name=payment_method]:checked');
            if (!selectedPayment) {
                alert("PILIH DAHULU METODE PEMBAYARAN"); // Perbaikan typo 'aler' -> 'alert'
                return;
            }

            const paymentMethod = selectedPayment.value;
            const customerNameInput = document.getElementById('customer_name')
                .value; // Perbaikan pengambil nama pelanggan

            try {
                const response = await fetch("{{ route('order.store') }}", {
                    method: "POST",
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector(`meta[name="csrf-token"]`).getAttribute(
                            'content')
                    },
                    body: JSON.stringify({
                        items: cart.map(item => ({
                            id: item.id,
                            qty: item.qty
                        })),
                        payment_method: paymentMethod, // Menggunakan paymentMethod ('cash' / 'midtrans')
                        customer_name: customerNameInput // Menggunakan variabel nama pelanggan yang benar
                    })
                });

                const result = await response.json();
                if (!response.ok) {
                    throw new Error(result.message || 'Gagal memproses transaksi');
                }

                if (result.payment_method === "midtrans") {
                    window.snap.pay(result.snap_token, {
                        onSuccess: function(result) {
                            alert("Payment success!");
                            window.open('/order/${result.order_id}/print', '_blank');
                            // cart[];
                            displayCart();
                            location.reload();
                        },
                        onPending: function(result) {
                            alert("Waiting for your payment!");
                            location.reload();
                        },
                        onError: function(result) {
                            alert("Payment failed!");
                            location.reload();
                        },
                        onClose: function() {
                            alert('You closed the popup without finishing the payment');
                        }
                    });
                } else {
                    alert("Transaksi Cash Berhasil");
                    emptyCart();
                    location.reload();
                }
            } catch (error) {
                console.error(error);
                alert(error.message);
            }
        }

        displayCart();
    </script>
</body>

</html>
