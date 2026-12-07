<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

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
                                $hasAddress = !empty($user['Address'])
                                    && !empty($user['City'])
                                    && !empty($user['Ward']);
                                ?>
                                <button type="button" class="btn btn-sm btn-outline-danger" id="newAddressBtn"
                                    <?= $hasAddress ? '' : 'style="display:none;"' ?>>
                                    <i class="fas fa-edit me-1"></i>Nhập địa chỉ mới
                                </button>
                            </div>

                            <!-- Existing Address Display -->
                            <div id="displayAddressSection" <?= $hasAddress ? '' : 'style="display:none;"' ?>>
                                <div class="card bg-light mb-3">
                                    <div class="card-body">
                                        <?php
                                        $fullAddress = [];
                                        if (!empty($user['HouseNumberGroup']))
                                            $fullAddress[] = $user['HouseNumberGroup'];
                                        if (!empty($user['Address']))
                                            $fullAddress[] = $user['Address'];
                                        if (!empty($user['Ward']))
                                            $fullAddress[] = $user['Ward'];
                                        if (!empty($user['City']))
                                            $fullAddress[] = $user['City'];
                                        $combinedAddress = implode(', ', $fullAddress);
                                        ?>
                                        <p class="mb-0" id="checkoutDefaultAddressText">
                                            <i class="fas fa-map-marker-alt me-2 text-danger"></i>
                                            <?= htmlspecialchars($combinedAddress); ?>
                                        </p>
                                        <input type="hidden" name="address_id" id="address_id"
                                            value="<?= htmlspecialchars($user['AddressID'] ?? '0') ?>">
                                    </div>
                                </div>
                            </div>

                            <!-- New Address Form -->
                            <div id="newAddressSection" <?= $hasAddress ? 'style="display:none;"' : '' ?>>
                                <!-- 2 Radio chọn nhập địa chỉ 3 cấp hoặc 2 cấp -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold d-block mb-2">Hình thức phân cấp địa chỉ:</label>
                                    <div class="d-flex flex-wrap gap-4">
                                        <div class="form-check">
                                            <input class="form-check-input checkout-level-radio" type="radio"
                                                name="checkout_address_level" id="checkoutLevel2" value="2_level">
                                            <label class="form-check-label" for="checkoutLevel2">
                                                Địa chỉ 2 cấp (Tỉnh/Thành - Phường/Xã)
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input checkout-level-radio" type="radio"
                                                name="checkout_address_level" id="checkoutLevel3" value="3_level" checked>
                                            <label class="form-check-label" for="checkoutLevel3">
                                                Địa chỉ 3 cấp (Tỉnh/Thành - Quận/Huyện - Phường/Xã)
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Chọn địa chỉ bằng bản đồ -->
                                <div class="mb-3 p-3 bg-light rounded border">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                        <span class="fw-semibold">
                                            <i class="fas fa-map-marked-alt me-1 text-danger"></i> Chọn địa chỉ bằng bản đồ
                                        </span>
                                        <div class="d-flex gap-2">
                                            <button type="button" class="btn btn-sm btn-outline-secondary" id="checkoutToggleMapBtn">
                                                <i class="fas fa-map me-1"></i> Mở / Ẩn bản đồ
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger" id="checkoutLocateMeBtn">
                                                <i class="fas fa-crosshairs me-1"></i> Vị trí hiện tại
                                            </button>
                                        </div>
                                    </div>

                                    <div id="checkoutMapWrapper" style="display: none;">
                                        <div class="input-group input-group-sm mb-2">
                                            <input type="text" class="form-control" id="checkoutMapSearchInput"
                                                placeholder="Tìm đường, phường/xã, thành phố trên bản đồ...">
                                            <button type="button" class="btn btn-outline-primary" id="checkoutMapSearchBtn">
                                                <i class="fas fa-search me-1"></i> Tìm
                                            </button>
                                        </div>
                                        <div id="checkoutMapCanvas" style="height: 260px; width: 100%; border-radius: 6px; z-index: 1;"></div>
                                        <div class="mt-2 small text-muted">
                                            <span id="checkoutMapCoordsPreview">Nhấp vào bản đồ hoặc kéo ghim để chọn vị trí</span>
                                        </div>
                                    </div>

                                    <input type="hidden" id="checkout_latitude" name="latitude" value="">
                                    <input type="hidden" id="checkout_longitude" name="longitude" value="">
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="new_house_group" name="new_house_group"
                                                placeholder="Số nhà / Số căn hộ" value="" required>
                                            <label for="new_house_group">Số nhà / Số căn hộ <span
                                                    class="text-danger">*</span></label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="new_address" name="new_address"
                                                placeholder="Địa chỉ" value="" required>
                                            <label for="new_address">Đường, Khu phố <span
                                                    class="text-danger">*</span></label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-6" id="checkoutCityCol">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="new_city" name="new_city"
                                                placeholder="Tỉnh/Thành phố" value="" required>
                                            <label for="new_city">Tỉnh/Thành phố <span
                                                    class="text-danger">*</span></label>
                                        </div>
                                    </div>
                                    <div class="col-md-6" id="checkoutDistrictCol">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="new_district" name="new_district"
                                                placeholder="Quận/Huyện" value="">
                                            <label for="new_district">Quận/Huyện</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6" id="checkoutWardCol">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="new_ward" name="new_ward"
                                                placeholder="Phường/Xã" value="" required>
                                            <label for="new_ward">Phường/Xã <span class="text-danger">*</span></label>
                                        </div>
                                    </div>
                                </div>

                                <?php if ($hasAddress): ?>
                                    <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
                                        <button type="button" class="btn btn-outline-secondary" id="useDefaultAddressBtn">
                                            <i class="fas fa-home me-1"></i>Dùng địa chỉ mặc định
                                        </button>
                                        <div class="d-flex gap-2">
                                            <button type="button" class="btn btn-outline-secondary" id="cancelNewAddressBtn">
                                                <i class="fas fa-times me-1"></i>Hủy
                                            </button>
                                            <button type="button" class="btn btn-danger" id="saveCheckoutAddressBtn">
                                                <i class="fas fa-save me-1"></i>Lưu địa chỉ
                                            </button>
                                        </div>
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
                    <hr>

                    <!-- Promo Code -->
                    <div class="mb-3" id="promoSection">
                        <label class="form-label small text-muted">Mã khuyến mãi</label>

                        <!-- Applied chip -->
                        <div id="promoChip" class="d-none mb-2">
                            <span class="badge bg-success fs-6 px-3 py-2">
                                <i class="fas fa-tag me-1"></i>
                                <span id="promoChipName"></span>
                                <span id="promoChipPct" class="ms-1"></span>
                                <button type="button" id="removePromoBtn"
                                    class="btn-close btn-close-white ms-2"
                                    style="font-size:.6rem;" aria-label="Xóa mã"></button>
                            </span>
                        </div>

                        <!-- Input + dropdown -->
                        <div id="promoInputArea" class="position-relative">
                            <div class="input-group input-group-sm">
                                <input type="text" id="promoCodeInput" class="form-control"
                                    placeholder="Nhập hoặc chọn mã khuyến mãi"
                                    autocomplete="off">
                                <button class="btn btn-outline-secondary" type="button" id="applyPromoBtn">Áp dụng</button>
                            </div>
                            <!-- Dropdown suggestions -->
                            <div id="promoDropdown"
                                 class="d-none position-absolute w-100 bg-white border rounded shadow-sm"
                                 style="z-index:9999; max-height:220px; overflow-y:auto; top:100%; left:0;">
                            </div>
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
                        <button id="placeOrderButton" class="btn btn-danger btn-lg">
                            <i class="fas fa-shopping-bag me-2"></i>Đặt hàng
                        </button>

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
        const checkoutTableBody = document.getElementById('checkoutTableBody');
        const orderSummaryCount = document.getElementById('orderSummaryCount');
        const orderSubtotal = document.getElementById('orderSubtotal');
        const orderTotal = document.getElementById('orderTotal');
        const checkoutForm = document.getElementById('checkoutForm');
        const errorAlert = document.getElementById('checkoutErrorAlert');
        const errorAlertMessage = document.getElementById('errorAlertMessage');
        const placeOrderButton = document.getElementById('placeOrderButton');


        const checkoutLatInput = document.getElementById('checkout_latitude');
        const checkoutLngInput = document.getElementById('checkout_longitude');
        const checkoutToggleMapBtn = document.getElementById('checkoutToggleMapBtn');
        const checkoutLocateMeBtn = document.getElementById('checkoutLocateMeBtn');
        const checkoutMapWrapper = document.getElementById('checkoutMapWrapper');
        const checkoutMapSearchInput = document.getElementById('checkoutMapSearchInput');
        const checkoutMapSearchBtn = document.getElementById('checkoutMapSearchBtn');
        const checkoutMapCoordsPreview = document.getElementById('checkoutMapCoordsPreview');

        const newAddressBtn = document.getElementById('newAddressBtn');
        const cancelNewAddressBtn = document.getElementById('cancelNewAddressBtn');
        const displayAddressSection = document.getElementById('displayAddressSection');
        const newAddressSection = document.getElementById('newAddressSection');

        let checkoutMapInstance = null;
        let checkoutMapMarker = null;
        const newHouseGroupInput = document.getElementById('new_house_group');

        // ── Địa chỉ: radio cấp + ẩn/hiện quận huyện ─────────────────
        const checkoutLevelRadios = document.querySelectorAll('input[name="checkout_address_level"]');
        const checkoutDistrictCol = document.getElementById('checkoutDistrictCol');
        const newDistrictInput = document.getElementById('new_district');

        function getCheckoutAddressLevel() {
            const r = document.querySelector('input[name="checkout_address_level"]:checked');
            return r ? r.value : '3_level';
        }

        function syncCheckoutAddressLevelUI() {
            if (checkoutDistrictCol) {
                checkoutDistrictCol.style.display = getCheckoutAddressLevel() === '2_level' ? 'none' : '';
            }
        }

        checkoutLevelRadios.forEach(r => r.addEventListener('change', syncCheckoutAddressLevelUI));
        syncCheckoutAddressLevelUI();



        function isVietnamCoords(lat, lng) {
            return lat >= 8.0 && lat <= 23.6 && lng >= 102.0 && lng <= 110.0;
        }

        function normalizeVietnamAdminParts(raw) {
            const isProvinceLike = (str) => /^(Tỉnh|Thành phố)\s+/i.test(str) || ['Hà Nội', 'Hồ Chí Minh', 'Đà Nẵng', 'Hải Phòng', 'Cần Thơ', 'Đồng Nai', 'Bình Dương', 'Bà Rịa - Vũng Tàu', 'Long An', 'Tây Ninh', 'Bình Phước', 'Lâm Đồng'].some(p => str.toLowerCase() === p.toLowerCase());
            const isDistrictLike = (str) => /^(Quận|Huyện|Thị xã|Thành phố)\s+/i.test(str);
            const isWardLike = (str) => /^(Phường|Xã|Thị trấn)\s+/i.test(str);
            const isHamletLike = (str) => /^(Khu phố|KP|Ấp|Thôn|Xóm|Tổ|Bản|Buôn|Sóc)\b/i.test(str);

            const parts = (raw.parts || []).map(s => String(s || '').trim()).filter(Boolean);

            // 1. Tỉnh/Thành phố
            let city = (raw.city || '').trim();
            if (!city || (isDistrictLike(city) && !isProvinceLike(city))) {
                const foundProv = parts.find(p => isProvinceLike(p) && !isDistrictLike(p));
                if (foundProv) city = foundProv;
            }
            if (/^Thành phố\s+Đồng Nai$/i.test(city)) {
                city = 'Tỉnh Đồng Nai';
            }

            // 2. Quận/Huyện
            let district = (raw.district || '').trim();
            if (!district || district === city || isWardLike(district) || isHamletLike(district)) {
                district = parts.find(p => p !== city && isDistrictLike(p) && !isWardLike(p)) || '';
            }

            // 3. Phường/Xã
            let ward = (raw.ward || '').trim();
            if (!ward || ward === city || ward === district || isHamletLike(ward) || isDistrictLike(ward)) {
                ward = parts.find(p => p !== city && p !== district && isWardLike(p)) || '';
            }

            // 4. Địa chỉ chi tiết
            let detailAddress = (raw.detailAddress || '').trim();
            const hamletFromParts = parts.find(p => isHamletLike(p) && p !== ward && p !== district && p !== city) || '';
            if (hamletFromParts && !detailAddress.toLowerCase().includes(hamletFromParts.toLowerCase())) {
                detailAddress = detailAddress ? `${detailAddress}, ${hamletFromParts}` : hamletFromParts;
            }
            if (!detailAddress) {
                detailAddress = parts.find(p => p !== ward && p !== district && p !== city && !isProvinceLike(p)) || '';
            }

            return { detailAddress, ward, district, city };
        }

        function parseNominatimVietnamAddress(place) {
            const addr = (place && place.address) ? place.address : {};
            const displayParts = (place && place.display_name)
                ? place.display_name.split(',').map(s => s.trim()).filter(Boolean)
                : [];

            const streetPart = [addr.house_number, addr.road].filter(Boolean).join(' ');
            const hamletPart = [addr.quarter, addr.neighbourhood, addr.hamlet].find(Boolean) || '';
            const detailAddress = [streetPart, hamletPart].filter(Boolean).join(', ');

            return normalizeVietnamAdminParts({
                detailAddress,
                ward: addr.ward || addr.suburb || addr.village || addr.town || '',
                district: addr.city_district || addr.district || addr.county || addr.city || '',
                city: addr.state || addr.province || addr.city || '',
                parts: displayParts
            });
        }

        function parseBigDataCloudAddress(data) {
            const info = (data && data.localityInfo && Array.isArray(data.localityInfo.administrative))
                ? data.localityInfo.administrative
                : [];
            const sortedAdmin = [...info].sort((a, b) => (b.adminLevel || 0) - (a.adminLevel || 0));
            const adminNames = sortedAdmin.map(item => item.name).filter(Boolean);

            const ward = adminNames.find(n => /^(Phường|Xã|Thị trấn)\s+/i.test(n)) || data.locality || '';
            const district = adminNames.find(n => /^(Quận|Huyện|Thị xã|Thành phố)\s+/i.test(n) && n !== data.principalSubdivision) || data.city || '';
            const city = data.principalSubdivision || '';
            const detailAddress = (data.locality && data.locality !== ward && data.locality !== district) ? data.locality : '';

            return normalizeVietnamAdminParts({
                detailAddress,
                ward,
                district,
                city,
                parts: [...adminNames, data.locality, data.city, data.principalSubdivision].filter(Boolean)
            });
        }

        function parsePhotonFeature(feature) {
            const props = (feature && feature.properties) ? feature.properties : {};
            const streetPart = [props.housenumber, props.street || props.name].filter(Boolean).join(' ');
            const parts = [props.name, props.street, props.district, props.locality, props.city, props.county, props.state].filter(Boolean);
            return normalizeVietnamAdminParts({
                detailAddress: streetPart,
                ward: props.district || props.locality || '',
                district: props.city || props.county || '',
                city: props.state || '',
                parts
            });
        }

        async function reverseGeocodeVietnam(lat, lng) {
            // 1. Thử Nominatim trước
            try {
                const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lng)}&accept-language=vi`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (res.ok) {
                    const place = await res.json();
                    if (place && place.address) {
                        const parsed = parseNominatimVietnamAddress(place);
                        if (parsed.city || parsed.ward || parsed.district) {
                            return parsed;
                        }
                    }
                }
            } catch (e) {
                console.warn('Nominatim reverse fallback:', e);
            }

            // 2. Fallback BigDataCloud (CORS mở 100%, không rate-limit strict)
            try {
                const res = await fetch(`https://api.bigdatacloud.net/data/reverse-geocode-client?latitude=${encodeURIComponent(lat)}&longitude=${encodeURIComponent(lng)}&localityLanguage=vi`);
                if (res.ok) {
                    const data = await res.json();
                    const parsed = parseBigDataCloudAddress(data);
                    if (parsed.city || parsed.ward || parsed.district) {
                        return parsed;
                    }
                }
            } catch (e) {
                console.warn('BigDataCloud reverse fallback:', e);
            }

            // 3. Fallback Photon Reverse
            try {
                const res = await fetch(`https://photon.komoot.io/reverse?lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lng)}`);
                if (res.ok) {
                    const geo = await res.json();
                    if (geo && Array.isArray(geo.features) && geo.features.length > 0) {
                        return parsePhotonFeature(geo.features[0]);
                    }
                }
            } catch (e) {
                console.warn('Photon reverse fallback:', e);
            }

            return null;
        }

        async function searchVietnamLocation(rawQuery, biasLat = 10.9447, biasLng = 106.8243) {
            const q = rawQuery.trim();
            if (!q) return null;

            const queryWithVN = /việt nam|vietnam/i.test(q) ? q : `${q}, Việt Nam`;

            // 1. Photon API (CORS mở 100%, tìm Phường/Thành phố/Đường cực nhạy)
            try {
                const url = `https://photon.komoot.io/api/?q=${encodeURIComponent(queryWithVN)}&limit=8&lat=${encodeURIComponent(biasLat)}&lon=${encodeURIComponent(biasLng)}`;
                const res = await fetch(url);
                if (res.ok) {
                    const data = await res.json();
                    if (data && Array.isArray(data.features) && data.features.length > 0) {
                        const vnFeature = data.features.find(f => {
                            const coords = f.geometry && f.geometry.coordinates;
                            const country = f.properties && (f.properties.countrycode || f.properties.country);
                            return (country && /vn|việt nam|vietnam/i.test(country)) || (Array.isArray(coords) && isVietnamCoords(coords[1], coords[0]));
                        }) || data.features[0];

                        if (vnFeature && vnFeature.geometry && Array.isArray(vnFeature.geometry.coordinates)) {
                            return {
                                lat: parseFloat(vnFeature.geometry.coordinates[1]),
                                lng: parseFloat(vnFeature.geometry.coordinates[0]),
                                parsed: parsePhotonFeature(vnFeature)
                            };
                        }
                    }
                }
            } catch (e) {
                console.warn('Photon search fallback:', e);
            }

            // 2. Fallback Nominatim Search
            try {
                const url = `https://nominatim.openstreetmap.org/search?format=jsonv2&limit=3&countrycodes=vn&accept-language=vi&q=${encodeURIComponent(q)}`;
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                if (res.ok) {
                    const results = await res.json();
                    if (Array.isArray(results) && results.length > 0) {
                        return {
                            lat: parseFloat(results[0].lat),
                            lng: parseFloat(results[0].lon),
                            parsed: null
                        };
                    }
                }
            } catch (e) {
                console.warn('Nominatim search fallback:', e);
            }

            // 3. Fallback Open-Meteo Geocoding (hỗ trợ tìm tên Thành phố / Thị xã / Phường)
            try {
                const url = `https://geocoding-api.open-meteo.com/v1/search?name=${encodeURIComponent(q)}&count=5&language=vi&format=json`;
                const res = await fetch(url);
                if (res.ok) {
                    const data = await res.json();
                    if (data && Array.isArray(data.results) && data.results.length > 0) {
                        const vnMatch = data.results.find(r => r.country_code === 'VN') || data.results[0];
                        return {
                            lat: parseFloat(vnMatch.latitude),
                            lng: parseFloat(vnMatch.longitude),
                            parsed: null
                        };
                    }
                }
            } catch (e) {
                console.warn('Open-Meteo search fallback:', e);
            }

            return null;
        }

        function applyParsedAddressToCheckout(parsed) {
            if (!parsed) return;
            if (parsed.detailAddress) {
                document.getElementById('new_address').value = parsed.detailAddress;
            }
            if (parsed.city) {
                document.getElementById('new_city').value = parsed.city;
            }
            if (parsed.ward) {
                document.getElementById('new_ward').value = parsed.ward;
            }

            const level = getCheckoutAddressLevel();
            if (level === '3_level') {
                // Nếu OSM trả về district thì điền, nếu không có thì tự động chuyển sang 2 cấp
                if (parsed.district) {
                    newDistrictInput.value = parsed.district;
                } else {
                    const level2Radio = document.getElementById('checkoutLevel2');
                    if (level2Radio) {
                        level2Radio.checked = true;
                        syncCheckoutAddressLevelUI();
                    }
                }
            } else {
                newDistrictInput.value = '';
            }
        }

        async function updateCheckoutMarkerAndFields(lat, lng, fallbackParsed = null) {
            const fixedLat = Number(lat).toFixed(7);
            const fixedLng = Number(lng).toFixed(7);
            checkoutLatInput.value = fixedLat;
            checkoutLngInput.value = fixedLng;
            checkoutMapCoordsPreview.textContent = `Tọa độ: ${fixedLat}, ${fixedLng} (Đang lấy địa chỉ...)`;

            if (checkoutMapInstance) {
                if (!checkoutMapMarker) {
                    checkoutMapMarker = L.marker([lat, lng], { draggable: true }).addTo(checkoutMapInstance);
                    checkoutMapMarker.on('dragend', function () {
                        const pos = checkoutMapMarker.getLatLng();
                        updateCheckoutMarkerAndFields(pos.lat, pos.lng);
                    });
                } else {
                    checkoutMapMarker.setLatLng([lat, lng]);
                }
                checkoutMapInstance.setView([lat, lng], 16);
            }

            const parsed = await reverseGeocodeVietnam(fixedLat, fixedLng);
            applyParsedAddressToCheckout(parsed || fallbackParsed);
            checkoutMapCoordsPreview.textContent = `Tọa độ: ${fixedLat}, ${fixedLng}`;
        }

        function initCheckoutMap() {
            if (checkoutMapInstance || typeof L === 'undefined') return;
            const defaultLat = parseFloat(checkoutLatInput.value) || 10.9447;
            const defaultLng = parseFloat(checkoutLngInput.value) || 106.8243;

            checkoutMapInstance = L.map('checkoutMapCanvas').setView([defaultLat, defaultLng], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(checkoutMapInstance);

            checkoutMapInstance.on('click', function (e) {
                updateCheckoutMarkerAndFields(e.latlng.lat, e.latlng.lng);
            });
        }

        if (checkoutToggleMapBtn) {
            checkoutToggleMapBtn.addEventListener('click', function () {
                const isHidden = checkoutMapWrapper.style.display === 'none';
                checkoutMapWrapper.style.display = isHidden ? 'block' : 'none';
                if (isHidden) {
                    initCheckoutMap();
                    setTimeout(() => {
                        if (checkoutMapInstance) checkoutMapInstance.invalidateSize();
                    }, 150);
                }
            });
        }

        if (checkoutLocateMeBtn) {
            checkoutLocateMeBtn.addEventListener('click', function () {
                if (!navigator.geolocation) {
                    errorAlert.classList.remove('d-none');
                    errorAlertMessage.textContent = 'Trình duyệt không hỗ trợ định vị GPS.';
                    return;
                }
                checkoutMapWrapper.style.display = 'block';
                initCheckoutMap();
                setTimeout(() => {
                    if (checkoutMapInstance) checkoutMapInstance.invalidateSize();
                }, 150);

                navigator.geolocation.getCurrentPosition(
                    pos => updateCheckoutMarkerAndFields(pos.coords.latitude, pos.coords.longitude),
                    () => {
                        errorAlert.classList.remove('d-none');
                        errorAlertMessage.textContent = 'Không thể lấy vị trí hiện tại. Vui lòng chọn trực tiếp trên bản đồ.';
                    }
                );
            });
        }

        async function handleCheckoutMapSearch() {
            const q = checkoutMapSearchInput.value.trim();
            if (!q) return;

            checkoutMapWrapper.style.display = 'block';
            initCheckoutMap();
            setTimeout(() => {
                if (checkoutMapInstance) checkoutMapInstance.invalidateSize();
            }, 100);

            const origHtml = checkoutMapSearchBtn.innerHTML;
            checkoutMapSearchBtn.disabled = true;
            checkoutMapSearchBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang tìm...';

            try {
                const biasLat = parseFloat(checkoutLatInput.value) || 10.9447;
                const biasLng = parseFloat(checkoutLngInput.value) || 106.8243;
                const found = await searchVietnamLocation(q, biasLat, biasLng);

                if (found && !isNaN(found.lat) && !isNaN(found.lng)) {
                    errorAlert.classList.add('d-none');
                    await updateCheckoutMarkerAndFields(found.lat, found.lng, found.parsed);
                } else {
                    errorAlert.classList.remove('d-none');
                    errorAlertMessage.textContent = 'Không tìm thấy vị trí phù hợp trên bản đồ. Hãy thử nhập rõ hơn (ví dụ: Phường Tam Hiệp, Biên Hòa).';
                }
            } catch (err) {
                console.error(err);
                errorAlert.classList.remove('d-none');
                errorAlertMessage.textContent = 'Không thể kết nối dịch vụ bản đồ. Vui lòng kiểm tra mạng và thử lại.';
            } finally {
                checkoutMapSearchBtn.disabled = false;
                checkoutMapSearchBtn.innerHTML = origHtml;
            }
        }

        if (checkoutMapSearchBtn) {
            checkoutMapSearchBtn.addEventListener('click', handleCheckoutMapSearch);
        }

        if (checkoutMapSearchInput) {
            checkoutMapSearchInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    handleCheckoutMapSearch();
                }
            });
        }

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

            const sessionCart = cartItems.map(item => {
                const book = allBooks.find(b => b.BookID == item.id);
                if (book) {
                    return {
                        product_id: item.id,
                        quantity: item.quantity,
                        price: parseFloat(book.Price)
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

        function updateCheckoutUI() {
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

            if (cartItems.length === 0) {
                Swal.fire({
                    title: 'Giỏ hàng trống',
                    text: 'Giỏ hàng của bạn đang trống. Vui lòng thêm sản phẩm vào giỏ hàng trước khi thanh toán.',
                    icon: 'warning',
                    confirmButtonColor: '#e74c3c',
                    confirmButtonText: 'Đi đến cửa hàng'
                }).then(() => {
                    window.location.href = '/shop';
                });
                return;
            }

            let html = '';
            let totalItems = 0;
            let subtotal = 0;

            cartItems.forEach(item => {
                const book = allBooks.find(b => b.BookID == item.id);

                if (book) {
                    const price = parseFloat(book.Price);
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

            orderSummaryCount.textContent = `${totalItems} sản phẩm`;
            orderSubtotal.textContent = `${subtotal.toLocaleString()} ₫`;

            window.orderSummary = {
                items: cartItems,
                subtotal: subtotal,
                total: subtotal,
                itemCount: totalItems,
                promoCode: '',
                discount: 0
            };

            applyCurrentPromo();

            window.cartSyncPromise = syncCartToSession();
        }

        window.currentPromo = null;
        window.promoState = 'empty';

        // ── Promo dropdown suggestions ─────────────────────────────
        let availablePromos = [];

        fetch('/api/promos/available')
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    availablePromos = (data.promos || []).filter(p => p.available);
                }
            })
            .catch(() => {});

        const promoCodeInput  = document.getElementById('promoCodeInput');
        const promoDropdown   = document.getElementById('promoDropdown');
        const promoChip       = document.getElementById('promoChip');
        const promoInputArea  = document.getElementById('promoInputArea');
        const promoChipName   = document.getElementById('promoChipName');
        const promoChipPct    = document.getElementById('promoChipPct');
        const removePromoBtn  = document.getElementById('removePromoBtn');

        function showPromoDropdown(query) {
            const matches = query
                ? availablePromos.filter(p =>
                    p.Name.toUpperCase().includes(query.toUpperCase()))
                : availablePromos;

            if (matches.length === 0) {
                promoDropdown.classList.add('d-none');
                return;
            }

            promoDropdown.innerHTML = matches.map(p => `
                <div class="promo-suggestion-item px-3 py-2 border-bottom"
                     style="cursor:pointer;"
                     data-code="${p.Name}">
                    <span class="fw-bold text-danger">${p.Name}</span>
                    <span class="ms-2 text-muted small">${p.Label}</span>
                    ${p.MinOrderAmount ? `<span class="ms-2 text-muted small">Đơn từ ${Number(p.MinOrderAmount).toLocaleString('vi-VN')} ₫</span>` : ''}
                    ${p.ExpiryDate ? `<span class="ms-2 text-muted small">HSD: ${p.ExpiryDate}</span>` : ''}
                </div>
            `).join('');

            promoDropdown.querySelectorAll('.promo-suggestion-item').forEach(item => {
                item.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                    promoCodeInput.value = this.dataset.code;
                    promoDropdown.classList.add('d-none');
                    document.getElementById('applyPromoBtn').click();
                });
                item.addEventListener('mouseover', function () {
                    this.style.background = '#f8f9fa';
                });
                item.addEventListener('mouseout', function () {
                    this.style.background = '';
                });
            });

            promoDropdown.classList.remove('d-none');
        }

        promoCodeInput.addEventListener('focus', function () {
            showPromoDropdown(this.value.trim());
        });

        promoCodeInput.addEventListener('input', function () {
            const val = this.value.trim();
            showPromoDropdown(val);

            if (val === '') {
                window.currentPromo = null;
                window.promoState = 'empty';
                document.getElementById('promoMessage').textContent = '';
                document.getElementById('promoMessage').className = 'form-text mt-1';
                applyCurrentPromo();
            } else {
                window.currentPromo = null;
                window.promoState = 'invalid';
                document.getElementById('promoMessage').className = 'form-text text-warning mt-1';
                document.getElementById('promoMessage').textContent = 'Nhấn "Áp dụng" để kiểm tra mã.';
                applyCurrentPromo();
            }
            updatePlaceOrderButton();
        });

        document.addEventListener('click', function (e) {
            if (!promoDropdown.contains(e.target) && e.target !== promoCodeInput) {
                promoDropdown.classList.add('d-none');
            }
        });

        // Remove applied promo
        removePromoBtn.addEventListener('click', function () {
            window.currentPromo = null;
            window.promoState = 'empty';
            promoCodeInput.value = '';
            document.getElementById('promoMessage').textContent = '';
            document.getElementById('promoMessage').className = 'form-text mt-1';
            promoChip.classList.add('d-none');
            promoInputArea.classList.remove('d-none');
            applyCurrentPromo();
            updatePlaceOrderButton();
        });

        function updatePlaceOrderButton() {
            if (window.promoState === 'invalid') {
                placeOrderButton.disabled = true;
                placeOrderButton.title = 'Mã khuyến mãi không hợp lệ. Vui lòng xóa hoặc nhập mã đúng.';
            } else {
                placeOrderButton.disabled = false;
                placeOrderButton.title = '';
            }
        }

        function applyCurrentPromo() {
            if (!window.orderSummary) return;
            const subtotal = window.orderSummary.subtotal;

            if (window.currentPromo) {
                // Số tiền giảm do server tính (Promo::calculateDiscount), không tự tính ở trình duyệt
                const discount = Number(window.currentPromo.discount_amount) || 0;
                const total = subtotal - discount;

                document.getElementById('discountLabel').textContent =
                    `Giảm giá (${window.currentPromo.name}):`;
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

        document.getElementById('applyPromoBtn').addEventListener('click', function () {
            const code = promoCodeInput.value.trim();
            const msgEl = document.getElementById('promoMessage');

            if (!code) {
                msgEl.className = 'form-text text-danger mt-1';
                msgEl.textContent = 'Vui lòng nhập mã khuyến mãi.';
                return;
            }

            this.disabled = true;
            this.textContent = 'Đang kiểm tra...';
            promoDropdown.classList.add('d-none');

            fetch('/api/promos/validate', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ code, subtotal: window.orderSummary ? window.orderSummary.subtotal : 0 })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    window.currentPromo = data.promo;
                    window.promoState = 'valid';
                    msgEl.className = 'form-text text-success mt-1';
                    msgEl.textContent = '';

                    // Show chip, hide input
                    promoChipName.textContent = data.promo.name;
                    promoChipPct.textContent  = `(${data.promo.label})`;
                    promoChip.classList.remove('d-none');
                    promoInputArea.classList.add('d-none');
                } else {
                    window.currentPromo = null;
                    window.promoState = 'invalid';
                    msgEl.className = 'form-text text-danger mt-1';
                    msgEl.textContent = data.message;
                }
                applyCurrentPromo();
                updatePlaceOrderButton();
            })
            .catch(() => {
                window.promoState = 'invalid';
                msgEl.className = 'form-text text-danger mt-1';
                msgEl.textContent = 'Lỗi kết nối. Vui lòng thử lại.';
                updatePlaceOrderButton();
            })
            .finally(() => {
                this.disabled = false;
                this.textContent = 'Áp dụng';
            });
        });

        window.buildCheckoutFormData = function(selectedPaymentMethod) {
            const formData = new FormData();
            const addressId = document.getElementById('address_id');

            const isUsingExistingAddress = addressId &&
                addressId.value !== '0' &&
                displayAddressSection &&
                displayAddressSection.style.display !== 'none';

            if (isUsingExistingAddress) {
                formData.append('address_id', addressId.value);
            } else {
                const houseGroup = newHouseGroupInput ? newHouseGroupInput.value.trim() : '';
                const detailAddress = document.getElementById('new_address').value.trim();
                formData.append('address_level', getCheckoutAddressLevel());
                formData.append('new_address', detailAddress);
                formData.append('new_house_group', houseGroup);
                formData.append('new_ward', document.getElementById('new_ward').value);
                formData.append('new_district', document.getElementById('new_district').value);
                formData.append('new_city', document.getElementById('new_city').value);
                formData.append('latitude', checkoutLatInput.value);
                formData.append('longitude', checkoutLngInput.value);
            }

            formData.append('payment_method_id', selectedPaymentMethod.value);

            if (window.currentPromo) {
                formData.append('promo_code', window.currentPromo.name);
                formData.append('promo_version', window.currentPromo.version);
            }

            return formData;
        };

        window.validateCheckoutForm = function() {
            if (window.promoState === 'invalid') {
                errorAlert.classList.remove('d-none');
                errorAlertMessage.textContent = 'Mã khuyến mãi không hợp lệ. Vui lòng xóa mã hoặc nhập mã đúng trước khi đặt hàng.';
                document.getElementById('promoCodeInput').scrollIntoView({ behavior: 'smooth', block: 'center' });
                document.getElementById('promoCodeInput').focus();
                return false;
            }

            const isUsingNewAddress = displayAddressSection ?
                displayAddressSection.style.display === 'none' : true;

            let requiredFields;
            if (isUsingNewAddress) {
                // Không dựa vào thuộc tính `required` (bị gỡ khi tải trang): kiểm tra trực tiếp các ô địa chỉ.
                const newAddressIds = ['new_house_group', 'new_address', 'new_city', 'new_ward'];
                if (getCheckoutAddressLevel() === '3_level') newAddressIds.push('new_district');
                requiredFields = newAddressIds
                    .map(id => document.getElementById(id))
                    .filter(Boolean);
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

        function togglePaymentButtons() {
            const selected = document.querySelector('input[name="paymentMethod"]:checked');
            const isPayPal = selected && selected.dataset.type === 'paypal';

            placeOrderButton.classList.toggle('d-none', isPayPal);
            document.getElementById('paypal-button-container').classList.toggle('d-none', !isPayPal);
        }

        document.querySelectorAll('input[name="paymentMethod"]').forEach(radio => {
            radio.addEventListener('change', togglePaymentButtons);
        });

        togglePaymentButtons();

        checkoutForm.querySelectorAll('input, select, textarea').forEach(element => {
            element.addEventListener('input', function () {
                if (this.value.trim()) this.classList.remove('is-invalid');
                if (checkoutForm.querySelectorAll('.is-invalid').length === 0) {
                    errorAlert.classList.add('d-none');
                }
            });
        });

        if (newAddressBtn) {
            newAddressBtn.addEventListener('click', function () {
                displayAddressSection.style.display = 'none';
                newAddressSection.style.display = 'block';
                newAddressBtn.style.display = 'none';
                document.getElementById('new_house_group').required = true;
                document.getElementById('new_address').required = true;
                document.getElementById('new_city').required = true;
                document.getElementById('new_ward').required = true;
                document.getElementById('address_id').value = '0';
            });
        }

        let savedAddressId = '<?= htmlspecialchars($user['AddressID'] ?? '0') ?>';
        const saveCheckoutAddressBtn = document.getElementById('saveCheckoutAddressBtn');
        const useDefaultAddressBtn = document.getElementById('useDefaultAddressBtn');

        if (cancelNewAddressBtn) {
            cancelNewAddressBtn.addEventListener('click', function () {
                displayAddressSection.style.display = 'block';
                newAddressSection.style.display = 'none';
                newAddressBtn.style.display = 'block';
                document.getElementById('new_house_group').required = false;
                document.getElementById('new_address').required = false;
                document.getElementById('new_city').required = false;
                document.getElementById('new_ward').required = false;
                document.getElementById('address_id').value = savedAddressId;
            });
        }

        if (saveCheckoutAddressBtn) {
            saveCheckoutAddressBtn.addEventListener('click', function () {
                // Validate required fields
                const houseGroup = document.getElementById('new_house_group').value.trim();
                const street = document.getElementById('new_address').value.trim();
                const city = document.getElementById('new_city').value.trim();
                const ward = document.getElementById('new_ward').value.trim();
                const level = getCheckoutAddressLevel();
                const district = document.getElementById('new_district').value.trim();

                if (!houseGroup) {
                    alert('Vui lòng nhập Số nhà / Số căn hộ.');
                    document.getElementById('new_house_group').focus();
                    return;
                }
                if (!street) {
                    alert('Vui lòng nhập Đường, Khu phố.');
                    document.getElementById('new_address').focus();
                    return;
                }
                if (!city) {
                    alert('Vui lòng nhập Tỉnh/Thành phố.');
                    document.getElementById('new_city').focus();
                    return;
                }
                if (level === '3_level' && !district) {
                    alert('Vui lòng nhập Quận/Huyện.');
                    document.getElementById('new_district').focus();
                    return;
                }
                if (!ward) {
                    alert('Vui lòng nhập Phường/Xã.');
                    document.getElementById('new_ward').focus();
                    return;
                }

                // Build display string for preview
                const combinedStreet = houseGroup + (street ? ', ' + street : '');
                const parts = [combinedStreet, ward];
                if (level === '3_level' && district) parts.push(district);
                parts.push(city);

                // Update the display card to show the new address
                const displayEl = document.querySelector('#displayAddressSection .card-body p');
                if (displayEl) {
                    displayEl.innerHTML = '<i class="fas fa-map-marker-alt me-2 text-danger"></i>' + parts.join(', ');
                }

                // Mark address_id = '0' so buildCheckoutFormData uses new_* fields
                document.getElementById('address_id').value = '0';

                // Switch back to display mode (data stays in new_* inputs for form submit)
                displayAddressSection.style.display = 'block';
                newAddressSection.style.display = 'none';
                newAddressBtn.style.display = 'block';

                // Remove required so form validation doesn't block when in display mode
                document.getElementById('new_house_group').required = false;
                document.getElementById('new_address').required = false;
                document.getElementById('new_city').required = false;
                document.getElementById('new_district').required = false;
                document.getElementById('new_ward').required = false;
            });
        }

        if (useDefaultAddressBtn) {
            useDefaultAddressBtn.addEventListener('click', function () {
                displayAddressSection.style.display = 'block';
                newAddressSection.style.display = 'none';
                newAddressBtn.style.display = 'block';
                document.getElementById('new_house_group').required = false;
                document.getElementById('new_address').required = false;
                document.getElementById('new_city').required = false;
                document.getElementById('new_district').required = false;
                document.getElementById('new_ward').required = false;
                document.getElementById('address_id').value = '<?= htmlspecialchars($user['AddressID'] ?? '0') ?>';
                // Clear new address inputs
                document.getElementById('new_house_group').value = '';
                document.getElementById('new_address').value = '';
                document.getElementById('new_city').value = '';
                document.getElementById('new_district').value = '';
                document.getElementById('new_ward').value = '';
            });
        }

        updateCheckoutUI();

        if (document.getElementById('displayAddressSection')) {
            document.getElementById('new_house_group').required = false;
            document.getElementById('new_address').required = false;
            document.getElementById('new_city').required = false;
            document.getElementById('new_ward').required = false;
        }
    });
</script>

<?php
require_once ROOT_PATH . '/config/paypal.php';
?>
<script src="https://www.paypal.com/sdk/js?client-id=<?= htmlspecialchars(PAYPAL_CLIENT_ID) ?>&currency=<?= PAYPAL_CURRENCY === 'VND' ? 'USD' : htmlspecialchars(PAYPAL_CURRENCY) ?>&intent=capture" defer></script>

<script>
    window.addEventListener('load', function () {
        if (typeof paypal === 'undefined') {
            console.warn('PayPal SDK chưa load. Kiểm tra Client ID trong config/paypal.php');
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

            createOrder: function (data, actions) {
                if (!window.validateCheckoutForm()) {
                    return Promise.reject(new Error('__silent__'));
                }

                const selected = document.querySelector('input[name="paymentMethod"]:checked');
                const formData = window.buildCheckoutFormData(selected);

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
                    return data.id;
                });
            },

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

            onCancel: function (data) {
                Swal.fire({
                    title: 'Đã hủy thanh toán',
                    text: 'Bạn đã hủy quá trình thanh toán PayPal.',
                    icon: 'warning',
                    confirmButtonColor: '#e74c3c',
                    confirmButtonText: 'Quay lại'
                });
            },

            onError: function (err) {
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

    #placeOrderButton:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        pointer-events: auto;
    }

    #paypal-button-container {
        min-height: 45px;
    }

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
