<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="container my-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3">
            <div class="account-sidebar card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h4 class="mb-0">Tài khoản của tôi</h4>
                </div>
                <div class="list-group list-group-flush">
                    <a href="/my-account" class="list-group-item list-group-item-action active">
                        <i class="fas fa-user me-2"></i> Thông tin tài khoản
                    </a>
                    <a href="/my-account/order-history" class="list-group-item list-group-item-action">
                        <i class="fas fa-clipboard-list me-2"></i> Lịch sử đơn hàng
                    </a>
                    <a href="/cart" class="list-group-item list-group-item-action">
                        <i class="fas fa-shopping-cart me-2"></i> Giỏ hàng
                    </a>
                    <a href="/logout" class="list-group-item list-group-item-action text-danger" id="sidebar-logout">
                        <i class="fas fa-sign-out-alt me-2"></i> Đăng xuất
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h4 class="mb-0">Thông tin cá nhân</h4>
                </div>
                <div class="card-body">
                    <!-- Success/Error Alert -->
                    <div id="accountUpdateAlert" class="alert alert-success alert-dismissible fade show d-none"
                        role="alert">
                        <span id="alertMessage">Thông tin đã được cập nhật thành công!</span>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                    <!-- Account Form -->
                    <form id="accountForm" method="POST" action="/my-account/update" data-aos="fade-up">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" id="Name" name="Name"
                                        placeholder="Họ và tên" value="<?php if (isset($user) && isset($user['Name']))
                                            echo htmlspecialchars($user['Name']); ?>" disabled>
                                    <label for="Name">Họ và tên <span class="text-danger">*</span></label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="email" class="form-control" id="Email" name="Email" placeholder="Email"
                                        disabled value="<?php if (isset($user) && isset($user['Email']))
                                            echo htmlspecialchars($user['Email']) ?>">
                                    <label for="Email">Email <span class="text-danger">*</span></label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="tel" class="form-control" id="Phone" name="Phone"
                                        placeholder="Số điện thoại" value="<?php if (isset($user) && isset($user['Phone']))
                                            echo htmlspecialchars($user['Phone'] ?? '') ?>" disabled>
                                    <label for="Phone">Số điện thoại <span class="text-danger">*</span></label>
                                </div>
                            </div>
                            <div class="col-md-6 d-flex align-items-center justify-content-end">
                                <div class="personal-info-buttons">
                                    <button type="button" class="btn btn-outline-primary" id="editPersonalInfoBtn">
                                        <i class="fas fa-user-edit me-2"></i> Cập nhật thông tin cá nhân
                                    </button>
                                    <div class="edit-mode-buttons" style="display: none;">
                                        <button type="button" class="btn btn-outline-secondary me-2"
                                            id="cancelPersonalInfoBtn">
                                            <i class="fas fa-times me-2"></i> Hủy
                                        </button>
                                        <button type="button" class="btn btn-primary" id="savePersonalInfoBtn">
                                            <i class="fas fa-save me-2"></i> Lưu
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="border-top pt-4 mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">Địa chỉ giao hàng mặc định</h5>
                                <?php
                                $hasAddress = isset($user) && !empty($user['Address']);
                                $currentLevel = $user['AddressLevel'] ?? '3_level';
                                $currentLat = $user['Latitude'] ?? '';
                                $currentLng = $user['Longitude'] ?? '';
                                ?>
                                <div class="address-buttons">
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="changeAddressBtn">
                                        <i class="fas fa-edit me-1"></i>Cập nhật địa chỉ
                                    </button>
                                </div>
                            </div>

                            <!-- Hiển thị địa chỉ -->
                            <div id="displayAddressSection">
                                <div class="card bg-light mb-3">
                                    <div class="card-body">
                                        <?php if ($hasAddress): ?>
                                            <p class="mb-0" id="defaultAddressText">
                                                <i class="fas fa-map-marker-alt me-2 text-danger"></i>
                                                <?php
                                                $addressParts = [];
                                                if (!empty($user['Address'])) {
                                                    $addressParts[] = $user['Address'];
                                                }
                                                if (!empty($user['Ward'])) {
                                                    $addressParts[] = $user['Ward'];
                                                }
                                                if (($currentLevel === '3_level') && !empty($user['District'])) {
                                                    $addressParts[] = $user['District'];
                                                }
                                                if (!empty($user['City'])) {
                                                    $addressParts[] = $user['City'];
                                                }
                                                echo htmlspecialchars(implode(', ', $addressParts));
                                                ?>
                                            </p>
                                        <?php else: ?>
                                            <p class="text-muted mb-0" id="defaultAddressText">
                                                <i class="fas fa-exclamation-circle me-2"></i>
                                                Bạn chưa có địa chỉ giao hàng mặc định. Vui lòng cập nhật địa chỉ.
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Form chỉnh sửa địa chỉ - ẩn ban đầu -->
                            <div id="editAddressSection" style="display: none;">
                                <div class="card border mb-3">
                                    <div class="card-body">
                                        <!-- 2 Radio chọn nhập địa chỉ 2 cấp hoặc 3 cấp -->
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold d-block mb-2">Hình thức phân cấp địa chỉ:</label>
                                            <div class="d-flex flex-wrap gap-4">
                                                <div class="form-check">
                                                    <input class="form-check-input address-level-radio" type="radio"
                                                        name="AddressLevel" id="addressLevel2" value="2_level"
                                                        <?php echo $currentLevel === '2_level' ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="addressLevel2">
                                                        Địa chỉ 2 cấp (Tỉnh/Thành - Phường/Xã)
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input address-level-radio" type="radio"
                                                        name="AddressLevel" id="addressLevel3" value="3_level"
                                                        <?php echo $currentLevel === '3_level' ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="addressLevel3">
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
                                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="toggleMapPickerBtn">
                                                        <i class="fas fa-map me-1"></i> Mở / Ẩn bản đồ
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger" id="locateMeBtn">
                                                        <i class="fas fa-crosshairs me-1"></i> Vị trí hiện tại
                                                    </button>
                                                </div>
                                            </div>

                                            <div id="mapPickerWrapper" style="display: none;">
                                                <div class="input-group input-group-sm mb-2">
                                                    <input type="text" class="form-control" id="mapSearchInput"
                                                        placeholder="Tìm đường, phường/xã, thành phố trên bản đồ...">
                                                    <button type="button" class="btn btn-outline-primary" id="mapSearchBtn">
                                                        <i class="fas fa-search me-1"></i> Tìm
                                                    </button>
                                                </div>
                                                <div id="addressMapCanvas" style="height: 280px; width: 100%; border-radius: 6px; z-index: 1;"></div>
                                                <div class="d-flex justify-content-between align-items-center mt-2 small text-muted">
                                                    <span id="mapCoordsPreview">
                                                        <?php if ($currentLat !== '' && $currentLng !== ''): ?>
                                                            Tọa độ: <?php echo htmlspecialchars($currentLat . ', ' . $currentLng); ?>
                                                        <?php else: ?>
                                                            Nhấp vào bản đồ hoặc kéo ghim để chọn vị trí
                                                        <?php endif; ?>
                                                    </span>
                                                </div>
                                            </div>

                                            <input type="hidden" id="Latitude" name="Latitude"
                                                value="<?php echo htmlspecialchars((string) $currentLat); ?>">
                                            <input type="hidden" id="Longitude" name="Longitude"
                                                value="<?php echo htmlspecialchars((string) $currentLng); ?>">
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-12">
                                                <div class="form-floating">
                                                    <input type="text" class="form-control" id="HouseNumberGroup" name="HouseNumberGroup"
                                                        placeholder="Số nhà / Số căn hộ"
                                                        value="" required>
                                                    <label for="HouseNumberGroup">Số nhà / Số căn hộ <span
                                                            class="text-danger">*</span></label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-12">
                                                <div class="form-floating">
                                                    <input type="text" class="form-control" id="Address" name="Address"
                                                        placeholder="Đường, Khu phố"
                                                        value="<?php echo isset($user['Address']) ? htmlspecialchars($user['Address']) : ''; ?>" required>
                                                    <label for="Address">Đường, Khu phố <span
                                                            class="text-danger">*</span></label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-4 mb-3 mb-md-0" id="cityCol">
                                                <div class="form-floating">
                                                    <input type="text" class="form-control" id="City" name="City"
                                                        placeholder="Tỉnh/Thành phố"
                                                        value="<?php echo isset($user['City']) ? htmlspecialchars($user['City']) : ''; ?>">
                                                    <label for="City">Tỉnh/Thành phố <span
                                                            class="text-danger">*</span></label>
                                                </div>
                                            </div>

                                            <div class="col-md-4 mb-3 mb-md-0" id="districtCol">
                                                <div class="form-floating">
                                                    <input type="text" class="form-control" id="District"
                                                        name="District" placeholder="Quận/Huyện"
                                                        value="<?php echo isset($user['District']) ? htmlspecialchars($user['District']) : ''; ?>">
                                                    <label for="District">Quận/Huyện <span
                                                            class="text-danger" id="districtRequiredMark">*</span></label>
                                                </div>
                                            </div>

                                            <div class="col-md-4" id="wardCol">
                                                <div class="form-floating">
                                                    <input type="text" class="form-control" id="Ward" name="Ward"
                                                        placeholder="Phường/Xã"
                                                        value="<?php echo isset($user['Ward']) ? htmlspecialchars($user['Ward']) : ''; ?>">
                                                    <label for="Ward">Phường/Xã <span
                                                            class="text-danger">*</span></label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-end gap-2">
                                            <button type="button" class="btn btn-outline-secondary"
                                                id="cancelAddressBtn">
                                                <i class="fas fa-times me-1"></i> Hủy
                                            </button>
                                            <button type="button" class="btn btn-primary" id="saveAddressBtn">
                                                <i class="fas fa-save me-1"></i> Lưu địa chỉ
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="border-top pt-4 mt-2">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">Đổi mật khẩu</h5>
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="toggleChangePasswordBtn">
                                    <i class="fas fa-key me-1"></i>Đổi mật khẩu
                                </button>
                            </div>
                            <div id="changePasswordSection" style="display:none;">
                                <div class="mb-3">
                                    <label for="currentPassword" class="form-label">Mật khẩu hiện tại <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="currentPassword" name="currentPassword" placeholder="Nhập mật khẩu hiện tại">
                                        <button class="btn btn-outline-secondary" type="button" id="toggleCurrentPwd">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="newPassword" class="form-label">Mật khẩu mới <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" id="newPassword" name="newPassword" placeholder="Tối thiểu 6 ký tự">
                                                <button class="btn btn-outline-secondary" type="button" id="toggleNewPwd">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="confirmPassword" class="form-label">Xác nhận mật khẩu mới <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" placeholder="Nhập lại mật khẩu mới">
                                                <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPwd">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="button" class="btn btn-outline-secondary" id="cancelChangePasswordBtn">
                                        <i class="fas fa-times me-1"></i> Hủy
                                    </button>
                                    <button type="button" class="btn btn-danger" id="savePasswordBtn">
                                        <i class="fas fa-save me-1"></i> Lưu mật khẩu
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script để xử lý form và hiệu ứng -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const alertBox = document.getElementById('accountUpdateAlert');
        const alertMessage = document.getElementById('alertMessage');

        // Personal info elements
        const editPersonalInfoBtn = document.getElementById('editPersonalInfoBtn');
        const cancelPersonalInfoBtn = document.getElementById('cancelPersonalInfoBtn');
        const savePersonalInfoBtn = document.getElementById('savePersonalInfoBtn');
        const personalInfoEditButtons = document.querySelector('.personal-info-buttons .edit-mode-buttons');

        // Address elements
        const changeAddressBtn = document.getElementById('changeAddressBtn');
        const cancelAddressBtn = document.getElementById('cancelAddressBtn');
        const saveAddressBtn = document.getElementById('saveAddressBtn');

        const displayAddressSection = document.getElementById('displayAddressSection');
        const editAddressSection = document.getElementById('editAddressSection');

        // Address level & map elements
        const levelRadios = document.querySelectorAll('.address-level-radio');
        const districtCol = document.getElementById('districtCol');
        const cityCol = document.getElementById('cityCol');
        const wardCol = document.getElementById('wardCol');
        const districtInput = document.getElementById('District');
        const latInput = document.getElementById('Latitude');
        const lngInput = document.getElementById('Longitude');
        const toggleMapPickerBtn = document.getElementById('toggleMapPickerBtn');
        const locateMeBtn = document.getElementById('locateMeBtn');
        const mapPickerWrapper = document.getElementById('mapPickerWrapper');
        const mapSearchInput = document.getElementById('mapSearchInput');
        const mapSearchBtn = document.getElementById('mapSearchBtn');
        const mapCoordsPreview = document.getElementById('mapCoordsPreview');

        let mapInstance = null;
        let mapMarker = null;

        // Personal info fields
        const nameField = document.getElementById('Name');
        const phoneField = document.getElementById('Phone');
        const houseGroupInput = document.getElementById('HouseNumberGroup');

        function buildFullAddressString(houseGroup, detailAddress, ward, district, city, addressLevel) {
            const parts = [];
            const cleanHouse = (houseGroup || '').trim().replace(/^,+|,+$/g, '').trim();
            const cleanDetail = (detailAddress || '').trim().replace(/^,+|,+$/g, '').trim();
            const cleanWard = (ward || '').trim().replace(/^,+|,+$/g, '').trim();
            const cleanDistrict = (district || '').trim().replace(/^,+|,+$/g, '').trim();
            const cleanCity = (city || '').trim().replace(/^,+|,+$/g, '').trim();

            if (cleanHouse) parts.push(cleanHouse);
            if (cleanDetail) parts.push(cleanDetail);
            if (cleanWard) parts.push(cleanWard);
            if (addressLevel === '3_level' && cleanDistrict) parts.push(cleanDistrict);
            if (cleanCity) parts.push(cleanCity);

            return parts.join(', ');
        }

        function buildCombinedStreetAddress(houseGroup, detailAddress) {
            const cleanHouse = (houseGroup || '').trim().replace(/^,+|,+$/g, '').trim();
            const cleanDetail = (detailAddress || '').trim().replace(/^,+|,+$/g, '').trim();
            if (cleanHouse && cleanDetail) {
                return `${cleanHouse}, ${cleanDetail}`;
            }
            return cleanHouse || cleanDetail;
        }

        function getSelectedAddressLevel() {
            const checked = document.querySelector('.address-level-radio:checked');
            return checked ? checked.value : '3_level';
        }

        function syncAddressLevelUI() {
            const level = getSelectedAddressLevel();
            if (level === '2_level') {
                districtCol.style.display = 'none';
                districtInput.value = '';
                cityCol.className = 'col-md-6 mb-3 mb-md-0';
                wardCol.className = 'col-md-6';
            } else {
                districtCol.style.display = 'block';
                cityCol.className = 'col-md-4 mb-3 mb-md-0';
                districtCol.className = 'col-md-4 mb-3 mb-md-0';
                wardCol.className = 'col-md-4';
            }
        }

        levelRadios.forEach(radio => {
            radio.addEventListener('change', syncAddressLevelUI);
        });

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

        function applyParsedAddressToMyAccount(parsed) {
            if (!parsed) return;
            if (parsed.detailAddress) {
                document.getElementById('Address').value = parsed.detailAddress;
            }
            if (parsed.city) {
                document.getElementById('City').value = parsed.city;
            }
            if (parsed.ward) {
                document.getElementById('Ward').value = parsed.ward;
            }

            const level = getSelectedAddressLevel();
            if (level === '3_level') {
                // Nếu OSM trả về district thì điền, nếu không có thì tự động chuyển sang 2 cấp
                if (parsed.district) {
                    document.getElementById('District').value = parsed.district;
                } else {
                    const level2Radio = document.getElementById('addressLevel2');
                    if (level2Radio) {
                        level2Radio.checked = true;
                        syncAddressLevelUI();
                    }
                }
            } else {
                document.getElementById('District').value = '';
            }
        }

        async function updateMarkerAndFields(lat, lng, shouldReverseGeocode = true, fallbackParsed = null) {
            const fixedLat = Number(lat).toFixed(7);
            const fixedLng = Number(lng).toFixed(7);
            latInput.value = fixedLat;
            lngInput.value = fixedLng;
            mapCoordsPreview.textContent = `Tọa độ: ${fixedLat}, ${fixedLng}` + (shouldReverseGeocode ? ' (Đang lấy địa chỉ...)' : '');

            if (mapInstance) {
                if (!mapMarker) {
                    mapMarker = L.marker([lat, lng], { draggable: true }).addTo(mapInstance);
                    mapMarker.on('dragend', function () {
                        const pos = mapMarker.getLatLng();
                        updateMarkerAndFields(pos.lat, pos.lng, true);
                    });
                } else {
                    mapMarker.setLatLng([lat, lng]);
                }
                mapInstance.setView([lat, lng], 16);
            }

            if (shouldReverseGeocode) {
                const parsed = await reverseGeocodeVietnam(fixedLat, fixedLng);
                applyParsedAddressToMyAccount(parsed || fallbackParsed);
                mapCoordsPreview.textContent = `Tọa độ: ${fixedLat}, ${fixedLng}`;
            } else if (fallbackParsed) {
                applyParsedAddressToMyAccount(fallbackParsed);
            }
        }

        function initAddressMap() {
            if (mapInstance || typeof L === 'undefined') return;
            const defaultLat = parseFloat(latInput.value) || 10.9447;
            const defaultLng = parseFloat(lngInput.value) || 106.8243;

            mapInstance = L.map('addressMapCanvas').setView([defaultLat, defaultLng], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(mapInstance);

            if (latInput.value && lngInput.value) {
                mapMarker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(mapInstance);
                mapMarker.on('dragend', function () {
                    const pos = mapMarker.getLatLng();
                    updateMarkerAndFields(pos.lat, pos.lng, true);
                });
            }

            mapInstance.on('click', function (e) {
                updateMarkerAndFields(e.latlng.lat, e.latlng.lng, true);
            });
        }

        if (toggleMapPickerBtn) {
            toggleMapPickerBtn.addEventListener('click', function () {
                const isHidden = mapPickerWrapper.style.display === 'none';
                mapPickerWrapper.style.display = isHidden ? 'block' : 'none';
                if (isHidden) {
                    initAddressMap();
                    setTimeout(() => {
                        if (mapInstance) mapInstance.invalidateSize();
                    }, 150);
                }
            });
        }

        if (locateMeBtn) {
            locateMeBtn.addEventListener('click', function () {
                if (!navigator.geolocation) {
                    showAlert('Trình duyệt không hỗ trợ định vị GPS', 'warning');
                    return;
                }
                mapPickerWrapper.style.display = 'block';
                initAddressMap();
                setTimeout(() => {
                    if (mapInstance) mapInstance.invalidateSize();
                }, 150);

                navigator.geolocation.getCurrentPosition(
                    pos => updateMarkerAndFields(pos.coords.latitude, pos.coords.longitude, true),
                    () => showAlert('Không thể lấy vị trí hiện tại. Vui lòng chọn trực tiếp trên bản đồ.', 'warning')
                );
            });
        }

        async function handleMyAccountMapSearch() {
            const q = mapSearchInput.value.trim();
            if (!q) return;

            mapPickerWrapper.style.display = 'block';
            initAddressMap();
            setTimeout(() => {
                if (mapInstance) mapInstance.invalidateSize();
            }, 100);

            const origHtml = mapSearchBtn.innerHTML;
            mapSearchBtn.disabled = true;
            mapSearchBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang tìm...';

            try {
                const biasLat = parseFloat(latInput.value) || 10.9447;
                const biasLng = parseFloat(lngInput.value) || 106.8243;
                const found = await searchVietnamLocation(q, biasLat, biasLng);

                if (found && !isNaN(found.lat) && !isNaN(found.lng)) {
                    alertBox.classList.add('d-none');
                    await updateMarkerAndFields(found.lat, found.lng, true, found.parsed);
                } else {
                    showAlert('Không tìm thấy vị trí phù hợp trên bản đồ. Hãy thử nhập rõ hơn (ví dụ: Phường Tam Hiệp, Biên Hòa).', 'warning');
                }
            } catch (err) {
                console.error(err);
                showAlert('Không thể kết nối dịch vụ bản đồ. Vui lòng kiểm tra mạng và thử lại.', 'danger');
            } finally {
                mapSearchBtn.disabled = false;
                mapSearchBtn.innerHTML = origHtml;
            }
        }

        if (mapSearchBtn) {
            mapSearchBtn.addEventListener('click', handleMyAccountMapSearch);
        }

        if (mapSearchInput) {
            mapSearchInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    handleMyAccountMapSearch();
                }
            });
        }

        // Personal info button handlers
        if (editPersonalInfoBtn) {
            editPersonalInfoBtn.addEventListener('click', function () {
                editPersonalInfoBtn.style.display = 'none';
                personalInfoEditButtons.style.display = 'flex';
                nameField.disabled = false;
                phoneField.disabled = false;
                nameField.focus();
            });
        }

        if (cancelPersonalInfoBtn) {
            cancelPersonalInfoBtn.addEventListener('click', function () {
                editPersonalInfoBtn.style.display = 'block';
                personalInfoEditButtons.style.display = 'none';
                nameField.disabled = true;
                phoneField.disabled = true;
                nameField.value = '<?php echo htmlspecialchars($user['Name'] ?? ''); ?>';
                phoneField.value = '<?php echo htmlspecialchars($user['Phone'] ?? ''); ?>';
            });
        }

        if (savePersonalInfoBtn) {
            savePersonalInfoBtn.addEventListener('click', function () {
                const name = nameField.value.trim();
                const phone = phoneField.value.trim();

                if (!name) {
                    showAlert('Vui lòng nhập họ tên của bạn', 'danger');
                    return;
                }

                if (!phone) {
                    showAlert('Vui lòng nhập số điện thoại', 'danger');
                    return;
                }

                if (!/^(?:\+84|0)([0-9]{9})$/.test(phone)) {
                    showAlert('Số điện thoại không hợp lệ', 'danger');
                    return;
                }

                const formData = new FormData();
                formData.append('Name', name);
                formData.append('Phone', phone);

                submitPersonalInfoForm(formData, 'personal');
            });
        }

        // Address button handlers
        if (changeAddressBtn) {
            changeAddressBtn.addEventListener('click', function () {
                displayAddressSection.style.display = 'none';
                editAddressSection.style.display = 'block';
                syncAddressLevelUI();
            });
        }

        if (cancelAddressBtn) {
            cancelAddressBtn.addEventListener('click', function () {
                displayAddressSection.style.display = 'block';
                editAddressSection.style.display = 'none';

                document.getElementById('Address').value = <?php echo json_encode($user['Address'] ?? ''); ?>;
                if (houseGroupInput) houseGroupInput.value = '';
                document.getElementById('City').value = <?php echo json_encode($user['City'] ?? ''); ?>;
                document.getElementById('District').value = <?php echo json_encode($user['District'] ?? ''); ?>;
                document.getElementById('Ward').value = <?php echo json_encode($user['Ward'] ?? ''); ?>;
                latInput.value = <?php echo json_encode((string) $currentLat); ?>;
                lngInput.value = <?php echo json_encode((string) $currentLng); ?>;

                const initLevel = '<?php echo htmlspecialchars($currentLevel); ?>';
                const targetRadio = document.querySelector(`.address-level-radio[value="${initLevel}"]`);
                if (targetRadio) targetRadio.checked = true;
                syncAddressLevelUI();
            });
        }

        if (saveAddressBtn) {
            saveAddressBtn.addEventListener('click', function () {
                const addressLevel = getSelectedAddressLevel();
                const houseGroup = houseGroupInput ? houseGroupInput.value.trim() : '';
                const detailAddress = document.getElementById('Address').value.trim();
                const city = document.getElementById('City').value.trim();
                const district = addressLevel === '3_level' ? document.getElementById('District').value.trim() : '';
                const ward = document.getElementById('Ward').value.trim();
                const latitude = latInput.value.trim();
                const longitude = lngInput.value.trim();

                const combinedStreet = buildCombinedStreetAddress(houseGroup, detailAddress);

                if (!combinedStreet) {
                    showAlert('Vui lòng nhập địa chỉ chi tiết hoặc số nhà, tổ', 'danger');
                    return;
                }

                if (!city) {
                    showAlert('Vui lòng nhập Tỉnh/Thành phố', 'danger');
                    return;
                }

                if (addressLevel === '3_level' && !district) {
                    showAlert('Vui lòng nhập Quận/Huyện', 'danger');
                    return;
                }

                if (!ward) {
                    showAlert('Vui lòng nhập Phường/Xã', 'danger');
                    return;
                }

                // Không ghi ngược combinedStreet vào ô Address trong form
                // để tránh lần sau mở lại bị hiện số nhà trong ô "Đường, Khu phố"

                const formData = new FormData();
                formData.append('AddressLevel', addressLevel);
                formData.append('Address', combinedStreet);
                formData.append('City', city);
                formData.append('District', district);
                formData.append('Ward', ward);
                formData.append('Latitude', latitude);
                formData.append('Longitude', longitude);
                formData.append('update_type', 'address');

                submitAddressForm(formData);
            });
        }

        function submitAddressForm(formData) {
            const saveBtn = saveAddressBtn;
            const originalBtnText = saveBtn.innerHTML;
            saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Đang lưu...';
            saveBtn.disabled = true;

            fetch('/my-account/update', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    saveBtn.innerHTML = originalBtnText;
                    saveBtn.disabled = false;

                    if (data.success) {
                        Swal.fire({
                            title: 'Thành công',
                            text: 'Địa chỉ đã được cập nhật thành công!',
                            icon: 'success',
                            confirmButtonColor: '#e74c3c',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            displayAddressSection.style.display = 'block';
                            editAddressSection.style.display = 'none';

                            const addressLevel = getSelectedAddressLevel();
                            const houseGroup = houseGroupInput ? houseGroupInput.value.trim() : '';
                            const detailAddress = document.getElementById('Address').value.trim();
                            const city = document.getElementById('City').value.trim();
                            const district = addressLevel === '3_level' ? document.getElementById('District').value.trim() : '';
                            const ward = document.getElementById('Ward').value.trim();

                            const combinedAddress = buildFullAddressString(
                                houseGroup,
                                detailAddress,
                                ward,
                                district,
                                city,
                                addressLevel
                            );
                            const cardBody = document.querySelector('#displayAddressSection .card-body');
                            if (cardBody) {
                                cardBody.innerHTML = `<p class="mb-0" id="defaultAddressText"><i class="fas fa-map-marker-alt me-2 text-danger"></i> ${combinedAddress}</p>`;
                            }
                        });
                    } else {
                        Swal.fire({
                            title: 'Lỗi',
                            text: data.message || 'Có lỗi xảy ra khi cập nhật địa chỉ',
                            icon: 'error',
                            confirmButtonColor: '#e74c3c',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    saveBtn.innerHTML = originalBtnText;
                    saveBtn.disabled = false;
                    Swal.fire({
                        title: 'Lỗi',
                        text: 'Có lỗi xảy ra khi kết nối đến máy chủ',
                        icon: 'error',
                        confirmButtonColor: '#e74c3c',
                        confirmButtonText: 'OK'
                    });
                    console.error('Error:', error);
                });
        }

        function submitPersonalInfoForm(formData, type) {
            if (type !== 'personal') {
                console.error('Invalid form type');
                return;
            }

            const saveBtn = savePersonalInfoBtn;
            const originalBtnText = saveBtn.innerHTML;
            saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Đang lưu...';
            saveBtn.disabled = true;

            formData.append('update_type', 'personal');

            fetch('/my-account/update', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    saveBtn.innerHTML = originalBtnText;
                    saveBtn.disabled = false;

                    if (data.success) {
                        Swal.fire({
                            title: 'Thành công',
                            text: 'Thông tin cá nhân đã được cập nhật thành công!',
                            icon: 'success',
                            confirmButtonColor: '#e74c3c',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            editPersonalInfoBtn.style.display = 'block';
                            personalInfoEditButtons.style.display = 'none';
                            nameField.disabled = true;
                            phoneField.disabled = true;
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'Lỗi',
                            text: data.message || 'Có lỗi xảy ra khi cập nhật thông tin cá nhân',
                            icon: 'error',
                            confirmButtonColor: '#e74c3c',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    saveBtn.innerHTML = originalBtnText;
                    saveBtn.disabled = false;
                    Swal.fire({
                        title: 'Lỗi',
                        text: 'Có lỗi xảy ra khi kết nối đến máy chủ',
                        icon: 'error',
                        confirmButtonColor: '#e74c3c',
                        confirmButtonText: 'OK'
                    });
                    console.error('Error:', error);
                });
        }

        function showAlert(message, type = 'success') {
            alertBox.classList.remove('d-none', 'alert-success', 'alert-danger', 'alert-warning');
            alertBox.classList.add(`alert-${type}`);
            alertMessage.textContent = message;
            alertBox.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }

        const sidebarLogout = document.getElementById('sidebar-logout');
        if (sidebarLogout) {
            sidebarLogout.addEventListener('click', function (e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Đăng xuất',
                    text: 'Bạn có chắc chắn muốn đăng xuất?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#e74c3c',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Đăng xuất',
                    cancelButtonText: 'Hủy'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '/logout';
                    }
                });
            });
        }

        // ── Đổi mật khẩu ──────────────────────────────────────────────
        const toggleChangePasswordBtn = document.getElementById('toggleChangePasswordBtn');
        const changePasswordSection = document.getElementById('changePasswordSection');
        const cancelChangePasswordBtn = document.getElementById('cancelChangePasswordBtn');
        const savePasswordBtn = document.getElementById('savePasswordBtn');
        const currentPasswordInput = document.getElementById('currentPassword');
        const newPasswordInput = document.getElementById('newPassword');
        const confirmPasswordInput = document.getElementById('confirmPassword');

        function togglePwdVisibility(input, btn) {
            if (input.type === 'password') {
                input.type = 'text';
                btn.innerHTML = '<i class="fas fa-eye-slash"></i>';
            } else {
                input.type = 'password';
                btn.innerHTML = '<i class="fas fa-eye"></i>';
            }
        }

        document.getElementById('toggleCurrentPwd').addEventListener('click', function () {
            togglePwdVisibility(currentPasswordInput, this);
        });
        document.getElementById('toggleNewPwd').addEventListener('click', function () {
            togglePwdVisibility(newPasswordInput, this);
        });
        document.getElementById('toggleConfirmPwd').addEventListener('click', function () {
            togglePwdVisibility(confirmPasswordInput, this);
        });

        toggleChangePasswordBtn.addEventListener('click', function () {
            changePasswordSection.style.display = 'block';
            toggleChangePasswordBtn.style.display = 'none';
            currentPasswordInput.focus();
        });

        cancelChangePasswordBtn.addEventListener('click', function () {
            changePasswordSection.style.display = 'none';
            toggleChangePasswordBtn.style.display = 'block';
            currentPasswordInput.value = '';
            newPasswordInput.value = '';
            confirmPasswordInput.value = '';
            currentPasswordInput.classList.remove('is-invalid');
            newPasswordInput.classList.remove('is-invalid');
            confirmPasswordInput.classList.remove('is-invalid');
        });

        savePasswordBtn.addEventListener('click', function () {
            currentPasswordInput.classList.remove('is-invalid');
            newPasswordInput.classList.remove('is-invalid');
            confirmPasswordInput.classList.remove('is-invalid');

            const current = currentPasswordInput.value;
            const pwd = newPasswordInput.value;
            const confirm = confirmPasswordInput.value;
            let valid = true;

            if (!current) {
                currentPasswordInput.classList.add('is-invalid');
                showAlert('Vui lòng nhập mật khẩu hiện tại.', 'danger');
                currentPasswordInput.focus();
                valid = false;
            } else if (!pwd) {
                newPasswordInput.classList.add('is-invalid');
                showAlert('Vui lòng nhập mật khẩu mới.', 'danger');
                newPasswordInput.focus();
                valid = false;
            } else if (pwd.length < 6) {
                newPasswordInput.classList.add('is-invalid');
                showAlert('Mật khẩu phải có ít nhất 6 ký tự.', 'danger');
                newPasswordInput.focus();
                valid = false;
            } else if (!confirm) {
                confirmPasswordInput.classList.add('is-invalid');
                showAlert('Vui lòng nhập lại mật khẩu xác nhận.', 'danger');
                confirmPasswordInput.focus();
                valid = false;
            } else if (pwd !== confirm) {
                confirmPasswordInput.classList.add('is-invalid');
                showAlert('Mật khẩu xác nhận không khớp.', 'danger');
                confirmPasswordInput.focus();
                valid = false;
            }

            if (!valid) return;

            savePasswordBtn.disabled = true;
            savePasswordBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang lưu...';

            const formData = new FormData();
            formData.append('CurrentPassword', current);
            formData.append('Password', pwd);

            fetch('/my-account/update', {
                method: 'POST',
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showAlert('Đổi mật khẩu thành công.', 'success');
                        changePasswordSection.style.display = 'none';
                        toggleChangePasswordBtn.style.display = 'block';
                        currentPasswordInput.value = '';
                        newPasswordInput.value = '';
                        confirmPasswordInput.value = '';
                    } else {
                        showAlert(data.message || 'Đổi mật khẩu thất bại.', 'danger');
                    }
                })
                .catch(() => showAlert('Lỗi kết nối. Vui lòng thử lại.', 'danger'))
                .finally(() => {
                    savePasswordBtn.disabled = false;
                    savePasswordBtn.innerHTML = '<i class="fas fa-save me-1"></i> Lưu mật khẩu';
                });
        });
    });
</script>

<style>
    .account-sidebar .list-group-item {
        border-radius: 0;
        padding: 12px 15px;
        transition: all 0.3s ease;
    }

    .account-sidebar .list-group-item.active {
        background-color: #e74c3c;
        border-color: #e74c3c;
        color: white;
    }

    .account-sidebar .list-group-item:hover:not(.active) {
        background-color: #f8f9fa;
    }

    .form-floating>.form-control {
        padding: 1rem 0.75rem;
    }

    .form-floating>label {
        padding: 1rem 0.75rem;
    }

    .form-floating>.form-control:focus~label,
    .form-floating>.form-control:not(:placeholder-shown)~label {
        opacity: 0.65;
        transform: scale(0.85) translateY(-0.5rem) translateX(0.15rem);
    }

    .personal-info-buttons .edit-mode-buttons,
    .address-buttons .edit-mode-buttons {
        display: flex;
        align-items: center;
    }
</style>
