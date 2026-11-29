<div class="container my-5">
    <h2 class="section-title mb-4">Thanh toán</h2>

    <div class="row">
        <!-- Checkout Form -->
        <div class="col-lg-8">
            <!-- User Information Form -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Thông tin giao hàng</h5>
                </div>
                <div class="card-body">
                    <!-- Error Alert -->
                    <div id="checkoutErrorAlert" class="alert alert-danger alert-dismissible fade show d-none"
                        role="alert">
                        <span id="errorAlertMessage">Vui lòng điền đầy đủ thông tin trước khi tiếp tục.</span>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                    <form id="checkoutForm" method="POST" action="/place-order">
                        <!-- Personal Information - Always Disabled -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" id="name" name="name"
                                        placeholder="Họ và tên" value="<?= htmlspecialchars($user['Name'] ?? '') ?>"
                                        disabled required>
                                    <label for="name">Họ và tên <span class="text-danger">*</span></label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Email"
                                        value="<?= htmlspecialchars($user['Email'] ?? '') ?>" disabled required>
                                    <label for="email">Email <span class="text-danger">*</span></label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="tel" class="form-control" id="phone" name="phone"
                                        placeholder="Số điện thoại"
                                        value="<?= htmlspecialchars($user['Phone'] ?? '') ?>" disabled required>
                                    <label for="phone">Số điện thoại <span class="text-danger">*</span></label>
                                </div>
                            </div>
                        </div>

                        <!-- Address Information -->
                        <div class="border-top pt-4 mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">Địa chỉ giao hàng</h5>
                                <?php
                                $hasAddress = !empty($user['Address']) && !empty($user['City']) && !empty($user['District']) && !empty($user['Ward']);
                                if ($hasAddress): ?>
                                    <button type="button" class="btn btn-sm btn-outline-danger" id="newAddressBtn">
                                        <i class="fas fa-edit me-1"></i>Nhập địa chỉ mới
                                    </button>
                                <?php endif; ?>
                            </div>

                            <!-- Existing Address Display -->
                            <?php if ($hasAddress): ?>
                                <div id="displayAddressSection">
                                    <div class="card bg-light mb-3">
                                        <div class="card-body">
                                            <?php
                                            $fullAddress = [];
                                            if (!empty($user['Address']))
                                                $fullAddress[] = $user['Address'];
                                            if (!empty($user['Ward']))
                                                $fullAddress[] = $user['Ward'];
                                            if (!empty($user['District']))
                                                $fullAddress[] = $user['District'];
                                            if (!empty($user['City']))
                                                $fullAddress[] = $user['City'];
                                            $combinedAddress = implode(', ', $fullAddress);
                                            ?>
                                            <p class="mb-0">
                                                <i class="fas fa-map-marker-alt me-2 text-danger"></i>
                                                <?= htmlspecialchars($combinedAddress); ?>
                                            </p>
                                            <input type="hidden" name="address_id" id="address_id"
                                                value="<?= htmlspecialchars($user['AddressID'] ?? '0') ?>">
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- New Address Form -->
                            <div id="newAddressSection" <?= $hasAddress ? 'style="display:none;"' : '' ?>>
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="new_address" name="new_address"
                                                placeholder="Địa chỉ" value="" required>
                                            <label for="new_address">Địa chỉ chi tiết <span
                                                    class="text-danger">*</span></label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-4">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="new_city" name="new_city"
                                                placeholder="Tỉnh/Thành phố" value="" required>
                                            <label for="new_city">Tỉnh/Thành phố <span
                                                    class="text-danger">*</span></label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="new_district"
                                                name="new_district" placeholder="Quận/Huyện" value="" required>
                                            <label for="new_district">Quận/Huyện <span
                                                    class="text-danger">*</span></label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="new_ward" name="new_ward"
                                                placeholder="Phường/Xã" value="" required>
                                            <label for="new_ward">Phường/Xã <span class="text-danger">*</span></label>
                                        </div>
                                    </div>
                                </div>

                                <?php if ($hasAddress): ?>
                                    <div class="text-end mb-3">
                                        <button type="button" class="btn btn-outline-secondary" id="cancelNewAddressBtn">
                                            <i class="fas fa-times me-1"></i>Hủy
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Phương thức thanh toán</h5>
                </div>
                <div class="card-body">
                    <div class="payment-methods">
                        <?php foreach ($payment_methods as $method): 
                            $isPaypal = stripos($method['Name'], 'paypal') !== false;
                            $isCod    = stripos($method['Name'], 'tiền mặt') !== false || stripos($method['Name'], 'cod') !== false;
                        ?>
                            <!-- *** SỬA 1/3: Hiện cả PayPal lẫn COD, ẩn các phương thức còn lại.
                                 GitHub gốc: ẩn tất cả trừ PayPal bằng style="display:none;", PayPal checked mặc định, data-type chỉ có 'paypal'/'standard'.
                                 Sau khi sửa: chỉ render PayPal và COD (continue bỏ qua phương thức khác),
                                 COD checked mặc định, data-type='cod' để togglePaymentButtons() nhận dạng đúng. -->
                            <?php if (!$isPaypal && !$isCod) continue; ?>
                            <div class="form-check payment-method-item mb-3<?= $isCod ? ' payment-method-selected' : '' ?>">
                                <input class="form-check-input" type="radio" name="paymentMethod"
                                    id="payment-<?= $method['PaymentMethodID'] ?>"
                                    value="<?= $method['PaymentMethodID'] ?>"
                                    data-type="<?= $isPaypal ? 'paypal' : 'cod' ?>"
                                    <?= $isCod ? 'checked' : '' ?>>
                                <label class="form-check-label d-flex align-items-center"
                                    for="payment-<?= $method['PaymentMethodID'] ?>">
                                    <?php if ($isPaypal): ?>
                                        <img src="https://www.paypalobjects.com/webstatic/mktg/Logo/pp-logo-100px.png"
                                             alt="PayPal" height="20" class="me-2">
                                    <?php elseif ($isCod): ?>
                                        <i class="fas fa-money-bill-wave text-success me-2"></i>
                                    <?php else: ?>
                                        <i class="fas fa-credit-card text-primary me-2"></i>
                                    <?php endif; ?>
                                    <?= htmlspecialchars($method['Name']) ?>
                                </label>
                                <?php if ($isPaypal): ?>
                                    <div class="form-text ms-4">
                                        Thanh toán qua ví PayPal hoặc thẻ Visa/Mastercard
                                    </div>
                                <?php elseif ($isCod): ?>
                                    <div class="form-text ms-4">Thanh toán khi nhận hàng</div>
                                <?php else: ?>
                                    <div class="form-text ms-4">Thanh toán qua thẻ hoặc ví điện tử</div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Order Items Preview -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Đơn hàng của bạn</h5>
                </div>
                <div class="card-body p-0">
                    <!-- Cart Items Table -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" width="80">Sản phẩm</th>
                                    <th scope="col">Tên sách</th>
                                    <th scope="col" class="text-center">Đơn giá</th>
                                    <th scope="col" class="text-center">Số lượng</th>
                                    <th scope="col" class="text-end">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody id="checkoutTableBody">
                                <!-- Cart items will be loaded here via JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4 position-sticky" style="top: 1rem;">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Tổng đơn hàng</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span>Tổng sản phẩm:</span>
                        <span id="orderSummaryCount">0 sản phẩm</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Tạm tính:</span>
                        <span id="orderSubtotal" class="fw-bold">0 ₫</span>
                    </div>
                    <!-- <div class="d-flex justify-content-between mb-3">
                        <span>Phí vận chuyển:</span>
                        <span id="orderShipping">30.000 ₫</span>
                    </div> -->
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Tạm tính:</span>
                        <span id="orderSubtotal" class="fw-bold">0 ₫</span>
                    </div>

                    <!-- Promo Code -->
                    <div class="mb-3">
                        <label class="form-label small text-muted">Mã khuyến mãi</label>
                        <div class="input-group input-group-sm">
                            <input type="text" id="promoCodeInput" class="form-control"
                                placeholder="Nhập mã khuyến mãi">
                            <button class="btn btn-outline-secondary" type="button" id="applyPromoBtn">Áp dụng</button>
                        </div>
                        <div id="promoMessage" class="form-text mt-1"></div>
                    </div>

                    <div id="discountRow" class="d-flex justify-content-between mb-3 text-success d-none">
                        <span id="discountLabel">Giảm giá (0%):</span>
                        <span id="orderDiscount" class="fw-bold">- 0 ₫</span>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="h5">Tổng cộng:</span>
                        <span id="orderTotal" class="h5 text-danger">0 ₫</span>
                    </div>
                    <div class="d-grid gap-2">
                        <!-- *** SỬA 2/3: Thêm nút COD và điều chỉnh PayPal container.
                             GitHub gốc: chỉ có <div id="paypal-button-container"> hiện mặc định, không có nút COD.
                             Sau khi sửa: thêm nút #placeOrderButton cho COD (hiện mặc định vì COD là checked mặc định),
                             PayPal container có class d-none (ẩn mặc định).
                             togglePaymentButtons() trong JS sẽ ẩn/hiện đúng theo lựa chọn radio. -->

                        <!-- Nút đặt hàng COD — hiện mặc định vì COD là phương thức mặc định -->
                        <button id="placeOrderButton" class="btn btn-danger btn-lg">
                            <i class="fas fa-shopping-bag me-2"></i>Đặt hàng
                        </button>

                        <!-- PayPal Smart Buttons — ẩn mặc định, hiện khi chọn PayPal -->
                        <div id="paypal-button-container" class="d-none"></div>

                        <a href="/cart" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Quay lại giỏ hàng
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Get cart items container elements
        const checkoutTableBody = document.getElementById('checkoutTableBody');
        const orderSummaryCount = document.getElementById('orderSummaryCount');
        const orderSubtotal = document.getElementById('orderSubtotal');
        const orderTotal = document.getElementById('orderTotal');
        const checkoutForm = document.getElementById('checkoutForm');
        const errorAlert = document.getElementById('checkoutErrorAlert');
        const errorAlertMessage = document.getElementById('errorAlertMessage');

        // *** SỬA 3/3: Thêm biến placeOrderButton cho nút COD.
        //     GitHub gốc: không có biến này, không có logic COD.
        //     Sau khi sửa: khai báo biến, thêm updatePlaceOrderButton(),
        //     click handler gọi /process_checkout, và togglePaymentButtons()
        //     để ẩn/hiện nút COD vs PayPal theo radio được chọn.
        const placeOrderButton = document.getElementById('placeOrderButton');

        // Function to sync localStorage cart to session — trả về Promise
        function syncCartToSession() {
            const savedCart = localStorage.getItem('cart');
            let cartItems = [];

            if (savedCart) {
                try {
                    const parsedData = JSON.parse(savedCart);
                    if (Array.isArray(parsedData)) {
                        cartItems = parsedData;
                    }
                } catch (error) {
                    console.error('Error parsing cart data:', error);
                    return Promise.resolve(false);
                }
            }

            if (cartItems.length === 0) {
                return Promise.resolve(false);
            }

            // Convert cart items to session format — dùng book.Price trực tiếp (số)
            const sessionCart = cartItems.map(item => {
                const book = allBooks.find(b => b.BookID == item.id);
                if (book) {
                    return {
                        product_id: item.id,
                        quantity: item.quantity,
                        price: parseFloat(book.Price) // Price là số, không dùng toLocaleString
                    };
                }
                return null;
            }).filter(item => item !== null);

            return fetch('/sync-cart', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ cart: sessionCart })
            })
            .then(response => response.json())
            .then(data => {
                console.log('Cart synced to session:', data);
                return data.success;
            })
            .catch(error => {
                console.error('Error syncing cart to session:', error);
                return false;
            });
        }

        // Function to update checkout UI
        function updateCheckoutUI() {
            // Get cart data from localStorage
            const savedCart = localStorage.getItem('cart');
            let cartItems = [];

            if (savedCart) {
                try {
                    const parsedData = JSON.parse(savedCart);
                    if (Array.isArray(parsedData)) {
                        cartItems = parsedData;
                    }
                } catch (error) {
                    console.error('Error parsing cart data:', error);
                }
            }

            // If cart is empty, redirect to cart page
            if (cartItems.length === 0) {
                Swal.fire({
                    title: 'Giỏ hàng trống',
                    text: 'Giỏ hàng của bạn đang trống. Vui lòng thêm sản phẩm vào giỏ hàng trước khi thanh toán.',
                    icon: 'warning',
                    confirmButtonColor: '#e74c3c',
                    confirmButtonText: 'Đi đến cửa hàng'
                }).then((result) => {
                    window.location.href = '/shop';
                });
                return;
            }

            // Generate cart items HTML
            let html = '';
            let totalItems = 0;
            let subtotal = 0;

            cartItems.forEach(item => {
                // Find book details from allBooks array
                const book = allBooks.find(b => b.BookID == item.id);

                if (book) {
                    const price = parseFloat(book.Price); // Price là số từ PHP, không cần convert
                    const itemTotal = price * item.quantity;
                    totalItems += item.quantity;
                    subtotal += itemTotal;

                    html += `
                <tr>
                    <td>
                        <img src="${book.ImageURL || '/img/img-not-available.png'}" alt="${book.Name}" class="img-fluid" 
                            style="max-width: 60px; max-height: 90px;">
                    </td>
                    <td>
                        <h6 class="mb-0">${book.Name}</h6>
                        <small class="text-muted">${book.Author}</small>
                    </td>
                    <td class="text-center">${price.toLocaleString('vi-VN')} ₫</td>
                    <td class="text-center">${item.quantity}</td>
                    <td class="text-end fw-bold">${itemTotal.toLocaleString('vi-VN')} ₫</td>
                </tr>
                `;
                }
            });

            checkoutTableBody.innerHTML = html;

            // Update summary
            orderSummaryCount.textContent = `${totalItems} sản phẩm`;
            orderSubtotal.textContent = `${subtotal.toLocaleString()} ₫`;

            // Store order summary for submission
            window.orderSummary = {
                items: cartItems,
                subtotal: subtotal,
                total: subtotal,
                itemCount: totalItems,
                promoCode: '',
                discount: 0
            };

            // Re-apply promo discount if already validated
            applyCurrentPromo();

            // Sync cart to session — lưu Promise để PayPal button có thể await
            window.cartSyncPromise = syncCartToSession();
        }

        // Promo state
        // null = chưa áp dụng gì, object = hợp lệ, false = không hợp lệ
        window.currentPromo = null;
        // Trạng thái của ô promo: 'empty' | 'valid' | 'invalid'
        window.promoState = 'empty';

        // *** SỬA 3/3 (tiếp): Disable nút COD khi promo chưa hợp lệ.
        //     GitHub gốc: không có hàm này.
        function updatePlaceOrderButton() {
            if (window.promoState === 'invalid') {
                placeOrderButton.disabled = true;
                placeOrderButton.title = 'Mã khuyến mãi không hợp lệ. Vui lòng xóa hoặc nhập mã đúng.';
            } else {
                placeOrderButton.disabled = false;
                placeOrderButton.title = '';
            }
        }

        // Khi người dùng thay đổi nội dung ô promo, reset trạng thái
        document.getElementById('promoCodeInput').addEventListener('input', function () {
            const val = this.value.trim();
            if (val === '') {
                window.currentPromo = null;
                window.promoState = 'empty';
                document.getElementById('promoMessage').textContent = '';
                document.getElementById('promoMessage').className = 'form-text mt-1';
                applyCurrentPromo();
            } else {
                // Có nội dung nhưng chưa bấm "Áp dụng" → coi như chưa hợp lệ
                window.currentPromo = null;
                window.promoState = 'invalid';
                document.getElementById('promoMessage').className = 'form-text text-warning mt-1';
                document.getElementById('promoMessage').textContent = 'Nhấn "Áp dụng" để kiểm tra mã.';
                applyCurrentPromo();
            }
            updatePlaceOrderButton(); // *** SỬA 3/3
        });

        function applyCurrentPromo() {
            if (!window.orderSummary) return;
            const subtotal = window.orderSummary.subtotal;

            if (window.currentPromo) {
                const discount = Math.round(subtotal * window.currentPromo.discounted / 100);
                const total = subtotal - discount;

                document.getElementById('discountLabel').textContent =
                    `Giảm giá (${window.currentPromo.discounted}% - ${window.currentPromo.name}):`;
                document.getElementById('orderDiscount').textContent = `- ${discount.toLocaleString()} ₫`;
                document.getElementById('discountRow').classList.remove('d-none');
                orderTotal.textContent = `${total.toLocaleString()} ₫`;

                window.orderSummary.discount = discount;
                window.orderSummary.total = total;
                window.orderSummary.promoCode = window.currentPromo.name;
            } else {
                document.getElementById('discountRow').classList.add('d-none');
                orderTotal.textContent = `${subtotal.toLocaleString()} ₫`;
                window.orderSummary.discount = 0;
                window.orderSummary.total = subtotal;
                window.orderSummary.promoCode = '';
            }
        }

        // Apply promo button handler
        document.getElementById('applyPromoBtn').addEventListener('click', function () {
            const code = document.getElementById('promoCodeInput').value.trim();
            const msgEl = document.getElementById('promoMessage');

            if (!code) {
                msgEl.className = 'form-text text-danger mt-1';
                msgEl.textContent = 'Vui lòng nhập mã khuyến mãi.';
                return;
            }

            this.disabled = true;
            this.textContent = 'Đang kiểm tra...';

            fetch('/api/promos/validate', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ code })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    window.currentPromo = data.promo;
                    window.promoState = 'valid';
                    msgEl.className = 'form-text text-success mt-1';
                    msgEl.textContent = `Áp dụng thành công! Giảm ${data.promo.discounted}%`;
                } else {
                    window.currentPromo = null;
                    window.promoState = 'invalid';
                    msgEl.className = 'form-text text-danger mt-1';
                    msgEl.textContent = data.message;
                }
                applyCurrentPromo();
                updatePlaceOrderButton(); // *** SỬA 3/3
            })
            .catch(() => {
                window.promoState = 'invalid';
                msgEl.className = 'form-text text-danger mt-1';
                msgEl.textContent = 'Lỗi kết nối. Vui lòng thử lại.';
                updatePlaceOrderButton(); // *** SỬA 3/3
            })
            .finally(() => {
                this.disabled = false;
                this.textContent = 'Áp dụng';
            });
        });

        // -----------------------------------------------------------------------
        // Hàm build FormData từ form checkout (dùng chung cho cả COD và PayPal)
        // Expose lên window để PayPal SDK (load sau) có thể gọi được
        // -----------------------------------------------------------------------
        window.buildCheckoutFormData = function(selectedPaymentMethod) {
            const formData = new FormData();
            const addressId = document.getElementById('address_id');
            const displayAddressSection = document.getElementById('displayAddressSection');

            const isUsingExistingAddress = addressId &&
                addressId.value !== '0' &&
                displayAddressSection &&
                displayAddressSection.style.display !== 'none';

            if (isUsingExistingAddress) {
                formData.append('address_id', addressId.value);
            } else {
                formData.append('new_address', document.getElementById('new_address').value);
                formData.append('new_ward', document.getElementById('new_ward').value);
                formData.append('new_district', document.getElementById('new_district').value);
                formData.append('new_city', document.getElementById('new_city').value);
            }

            formData.append('payment_method_id', selectedPaymentMethod.value);

            if (window.currentPromo) {
                formData.append('promo_code', window.currentPromo.name);
            }

            return formData;
        };

        // -----------------------------------------------------------------------
        // Validate form trước khi đặt hàng (dùng chung cho cả COD và PayPal)
        // Trả về true nếu hợp lệ — expose lên window
        // -----------------------------------------------------------------------
        window.validateCheckoutForm = function() {
            // Chặn nếu mã promo không hợp lệ
            if (window.promoState === 'invalid') {
                errorAlert.classList.remove('d-none');
                errorAlertMessage.textContent = 'Mã khuyến mãi không hợp lệ. Vui lòng xóa mã hoặc nhập mã đúng trước khi đặt hàng.';
                document.getElementById('promoCodeInput').scrollIntoView({ behavior: 'smooth', block: 'center' });
                document.getElementById('promoCodeInput').focus();
                return false;
            }

            const isUsingNewAddress = document.getElementById('displayAddressSection') ?
                document.getElementById('displayAddressSection').style.display === 'none' : true;

            let requiredFields;
            if (isUsingNewAddress) {
                requiredFields = document.querySelectorAll('#newAddressSection [required]');
            } else {
                requiredFields = document.querySelectorAll('#checkoutForm [required]:not([id^="new_"])');
            }

            let isValid = true;
            let firstInvalidField = null;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = field;
                } else {
                    field.classList.remove('is-invalid');
                }
            });

            if (!isValid) {
                errorAlert.classList.remove('d-none');
                errorAlertMessage.textContent = 'Vui lòng điền đầy đủ thông tin trước khi tiếp tục.';
                if (firstInvalidField) {
                    firstInvalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstInvalidField.focus();
                }
                return false;
            }

            const selectedPaymentMethod = document.querySelector('input[name="paymentMethod"]:checked');
            if (!selectedPaymentMethod) {
                errorAlert.classList.remove('d-none');
                errorAlertMessage.textContent = 'Vui lòng chọn phương thức thanh toán.';
                return false;
            }

            return true;
        };

        // -----------------------------------------------------------------------
        // Xử lý sau khi đặt hàng thành công — expose lên window
        // -----------------------------------------------------------------------
        window.handleOrderSuccess = function(orderId) {
            Swal.fire({
                title: 'Đặt hàng thành công!',
                text: 'Đơn hàng đã được đặt thành công. Cảm ơn bạn đã mua hàng!',
                icon: 'success',
                confirmButtonColor: '#e74c3c',
                confirmButtonText: 'Xem đơn hàng'
            }).then(() => {
                localStorage.removeItem('cart');
                if (typeof window.updateCartInterface === 'function') {
                    window.updateCartInterface();
                }
                window.location.href = `/my-account/order-history/order-detail?id=${orderId}`;
            });
        };

        // *** SỬA 3/3 (tiếp): Click handler nút COD — gọi /process_checkout.
        //     GitHub gốc: không có đoạn này.
        // -----------------------------------------------------------------------
        // Nút "Đặt hàng" — COD
        // -----------------------------------------------------------------------
        placeOrderButton.addEventListener('click', function () {
            if (!window.validateCheckoutForm()) return;

            const selectedPaymentMethod = document.querySelector('input[name="paymentMethod"]:checked');
            const syncPromise = window.cartSyncPromise instanceof Promise
                ? window.cartSyncPromise
                : syncCartToSession();

            placeOrderButton.disabled = true;
            placeOrderButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Đang xử lý...';

            syncPromise
                .then(function () {
                    const formData = window.buildCheckoutFormData(selectedPaymentMethod);
                    return fetch('/process_checkout', {
                        method: 'POST',
                        body: formData
                    });
                })
                .then(function (response) {
                    if (!response.ok) throw new Error('Network error');
                    return response.json();
                })
                .then(function (data) {
                    if (data.success) {
                        window.handleOrderSuccess(data.orderId);
                    } else {
                        Swal.fire({
                            title: 'Đặt hàng thất bại',
                            text: data.message || 'Có lỗi xảy ra khi đặt hàng. Vui lòng thử lại sau.',
                            icon: 'error',
                            confirmButtonColor: '#e74c3c',
                            confirmButtonText: 'Đóng'
                        });
                    }
                })
                .catch(function (error) {
                    console.error('Checkout error:', error);
                    Swal.fire({
                        title: 'Lỗi kết nối',
                        text: 'Có lỗi xảy ra khi kết nối đến máy chủ. Vui lòng thử lại sau.',
                        icon: 'error',
                        confirmButtonColor: '#e74c3c',
                        confirmButtonText: 'Đóng'
                    });
                })
                .finally(function () {
                    placeOrderButton.disabled = false;
                    placeOrderButton.innerHTML = '<i class="fas fa-shopping-bag me-2"></i>Đặt hàng';
                });
        });

        // *** SỬA 3/3 (tiếp): Ẩn/hiện nút COD vs PayPal theo radio được chọn.
        //     GitHub gốc: không có hàm này.
        // -----------------------------------------------------------------------
        // Ẩn/hiện nút tùy theo phương thức thanh toán được chọn
        // -----------------------------------------------------------------------
        function togglePaymentButtons() {
            const selected = document.querySelector('input[name="paymentMethod"]:checked');
            const isPayPal = selected && selected.dataset.type === 'paypal';

            placeOrderButton.classList.toggle('d-none', isPayPal);
            document.getElementById('paypal-button-container').classList.toggle('d-none', !isPayPal);
        }

        document.querySelectorAll('input[name="paymentMethod"]').forEach(radio => {
            radio.addEventListener('change', togglePaymentButtons);
        });

        // Khởi tạo lần đầu — COD checked mặc định nên nút COD hiện, PayPal ẩn
        togglePaymentButtons();

        // -----------------------------------------------------------------------
        // Form input — clear validation errors
        // -----------------------------------------------------------------------
        checkoutForm.querySelectorAll('input, select, textarea').forEach(element => {
            element.addEventListener('input', function () {
                if (this.value.trim()) this.classList.remove('is-invalid');
                if (checkoutForm.querySelectorAll('.is-invalid').length === 0) {
                    errorAlert.classList.add('d-none');
                }
            });
        });

        // -----------------------------------------------------------------------
        // Xử lý địa chỉ mới / địa chỉ có sẵn
        // -----------------------------------------------------------------------
        const newAddressBtn = document.getElementById('newAddressBtn');
        const cancelNewAddressBtn = document.getElementById('cancelNewAddressBtn');
        const displayAddressSection = document.getElementById('displayAddressSection');
        const newAddressSection = document.getElementById('newAddressSection');

        if (newAddressBtn) {
            newAddressBtn.addEventListener('click', function () {
                displayAddressSection.style.display = 'none';
                newAddressSection.style.display = 'block';
                newAddressBtn.style.display = 'none';
                document.getElementById('new_address').required = true;
                document.getElementById('new_city').required = true;
                document.getElementById('new_district').required = true;
                document.getElementById('new_ward').required = true;
                document.getElementById('address_id').value = '0';
            });
        }

        if (cancelNewAddressBtn) {
            cancelNewAddressBtn.addEventListener('click', function () {
                displayAddressSection.style.display = 'block';
                newAddressSection.style.display = 'none';
                newAddressBtn.style.display = 'block';
                document.getElementById('new_address').required = false;
                document.getElementById('new_city').required = false;
                document.getElementById('new_district').required = false;
                document.getElementById('new_ward').required = false;
                document.getElementById('address_id').value = '<?= htmlspecialchars($user['AddressID'] ?? '0') ?>';
            });
        }

        // -----------------------------------------------------------------------
        // Khởi tạo UI
        // -----------------------------------------------------------------------
        updateCheckoutUI();

        if (document.getElementById('displayAddressSection')) {
            document.getElementById('new_address').required = false;
            document.getElementById('new_city').required = false;
            document.getElementById('new_district').required = false;
            document.getElementById('new_ward').required = false;
        }
    });
</script>

<?php
// Lấy PayPal Client ID để inject vào JS
require_once ROOT_PATH . '/config/paypal.php';
?>
<!-- PayPal JS SDK — chỉ load khi có Client ID hợp lệ -->
<script src="https://www.paypal.com/sdk/js?client-id=<?= htmlspecialchars(PAYPAL_CLIENT_ID) ?>&currency=<?= PAYPAL_CURRENCY === 'VND' ? 'USD' : htmlspecialchars(PAYPAL_CURRENCY) ?>&intent=capture" defer></script>

<script>
    // Khởi tạo PayPal Buttons sau khi PayPal SDK đã load
    window.addEventListener('load', function () {
        if (typeof paypal === 'undefined') {
            console.warn('PayPal SDK chưa load. Kiểm tra Client ID trong config/paypal.php');
            // Hiển thị thông báo lỗi trong container PayPal thay vì để trống
            const container = document.getElementById('paypal-button-container');
            if (container) {
                container.innerHTML = `
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <span>PayPal chưa được cấu hình. Vui lòng chọn phương thức thanh toán khác hoặc liên hệ hỗ trợ.</span>
                    </div>`;
            }
            return;
        }

        paypal.Buttons({
            style: {
                layout: 'vertical',
                shape:  'rect',
                label:  'checkout',
                height: 45
            },

            // ---------------------------------------------------------------
            // Bước 1: Tạo PayPal Order (gọi lên server)
            // ---------------------------------------------------------------
            createOrder: function (data, actions) {
                // Validate form trước khi mở popup PayPal
                if (!window.validateCheckoutForm()) {
                    return Promise.reject(new Error('__silent__'));
                }

                const selected = document.querySelector('input[name="paymentMethod"]:checked');
                const formData = window.buildCheckoutFormData(selected);

                // Đảm bảo cart đã được sync lên session trước khi gọi server
                const syncPromise = window.cartSyncPromise instanceof Promise
                    ? window.cartSyncPromise
                    : syncCartToSession();

                return syncPromise.then(() => {
                    return fetch('/paypal/create-order', {
                        method: 'POST',
                        body: formData
                    });
                })
                .then(res => {
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    return res.json();
                })
                .then(data => {
                    console.log('[PayPal] create-order response:', data);
                    if (!data.success) {
                        Swal.fire({
                            title: 'Không thể tạo giao dịch',
                            text: data.message || 'Không thể tạo giao dịch PayPal.',
                            icon: 'error',
                            confirmButtonColor: '#e74c3c'
                        });
                        return Promise.reject(new Error('__silent__'));
                    }
                    return data.id; // PayPal Order ID
                });
            },

            // ---------------------------------------------------------------
            // Bước 2: User đã approve trên popup PayPal → capture
            // ---------------------------------------------------------------
            onApprove: function (data, actions) {
                Swal.fire({
                    title: 'Đang xử lý thanh toán...',
                    text: 'Vui lòng chờ trong giây lát.',
                    icon: 'info',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => Swal.showLoading()
                });

                return fetch('/paypal/capture-order', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ paypalOrderId: data.orderID })
                })
                .then(res => res.json())
                .then(result => {
                    Swal.close();
                    if (result.success) {
                        window.handleOrderSuccess(result.orderId);
                    } else {
                        Swal.fire({
                            title: 'Thanh toán thất bại',
                            text: result.message || 'Có lỗi xảy ra. Vui lòng thử lại.',
                            icon: 'error',
                            confirmButtonColor: '#e74c3c',
                            confirmButtonText: 'Đóng'
                        });
                    }
                })
                .catch(err => {
                    Swal.close();
                    console.error('Capture error:', err);
                    Swal.fire({
                        title: 'Lỗi kết nối',
                        text: 'Không thể hoàn tất thanh toán. Vui lòng thử lại.',
                        icon: 'error',
                        confirmButtonColor: '#e74c3c'
                    });
                });
            },

            // ---------------------------------------------------------------
            // User đóng popup PayPal mà không thanh toán
            // ---------------------------------------------------------------
            onCancel: function (data) {
                Swal.fire({
                    title: 'Đã hủy thanh toán',
                    text: 'Bạn đã hủy quá trình thanh toán PayPal.',
                    icon: 'warning',
                    confirmButtonColor: '#e74c3c',
                    confirmButtonText: 'Quay lại'
                });
            },

            // ---------------------------------------------------------------
            // Lỗi từ PayPal SDK (chỉ hiện khi lỗi thật, không phải do mình reject)
            // ---------------------------------------------------------------
            onError: function (err) {
                // Bỏ qua lỗi silent (do mình chủ động reject sau khi đã hiện Swal)
                if (err && err.message === '__silent__') return;

                console.error('[PayPal] onError:', err);
                Swal.fire({
                    title: 'Lỗi PayPal',
                    html: `<p>Có lỗi xảy ra với PayPal.</p>
                           <p class="text-muted small mt-2">Chi tiết: <code>${String(err)}</code></p>
                           <p class="mt-2">Vui lòng kiểm tra lại thông tin thanh toán hoặc thử phương thức khác.</p>`,
                    icon: 'error',
                    confirmButtonColor: '#e74c3c'
                });
            }

        }).render('#paypal-button-container');
    });
</script>

<style>
    .payment-method-item {
        padding: 0.75rem;
        border-radius: 0.25rem;
        transition: all 0.2s;
        border: 1px solid transparent;
    }

    .payment-method-item:hover {
        background-color: rgba(231, 76, 60, 0.05);
    }

    .payment-method-item .form-check-input:checked {
        background-color: #0070ba;
        border-color: #0070ba;
    }

    .payment-method-item.payment-method-selected,
    .payment-method-item:has(.form-check-input:checked) {
        background-color: rgba(0, 112, 186, 0.06);
        border: 1px solid rgba(0, 112, 186, 0.35);
        border-radius: 8px;
    }

    .payment-method-item .form-check-label {
        cursor: pointer;
        font-weight: 500;
    }

    /* *** SỬA 3/3: Style cho nút COD khi bị disabled (promo chưa hợp lệ) */
    #placeOrderButton:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        pointer-events: auto;
    }

    /* PayPal container */
    #paypal-button-container {
        min-height: 45px;
    }

    /* Form validation */
    .form-control.is-invalid,
    .form-select.is-invalid {
        border-color: #dc3545;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right calc(0.375em + 0.1875rem) center;
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    }

    .form-select.is-invalid {
        padding-right: 4.125rem;
        background-position: right 0.75rem center, center right 2.25rem;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e"), url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
    }
</style>
