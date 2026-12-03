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
                                                        name="AddressLevel" id="addressLevel3" value="3_level"
                                                        <?php echo $currentLevel === '3_level' ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="addressLevel3">
                                                        Địa chỉ 3 cấp (Tỉnh/Thành - Quận/Huyện - Phường/Xã)
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input address-level-radio" type="radio"
                                                        name="AddressLevel" id="addressLevel2" value="2_level"
                                                        <?php echo $currentLevel === '2_level' ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="addressLevel2">
                                                        Địa chỉ 2 cấp (Tỉnh/Thành - Phường/Xã)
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
                                                    <input type="text" class="form-control" id="Address" name="Address"
                                                        placeholder="Địa chỉ chi tiết"
                                                        value="<?php echo isset($user['Address']) ? htmlspecialchars($user['Address']) : ''; ?>">
                                                    <label for="Address">Địa chỉ chi tiết <span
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

        function updateMarkerAndFields(lat, lng, shouldReverseGeocode = true) {
            const fixedLat = Number(lat).toFixed(7);
            const fixedLng = Number(lng).toFixed(7);
            latInput.value = fixedLat;
            lngInput.value = fixedLng;
            mapCoordsPreview.textContent = `Tọa độ: ${fixedLat}, ${fixedLng}`;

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

        function parseNominatimVietnamAddress(place) {
            const addr = (place && place.address) ? place.address : {};
            const displayParts = (place && place.display_name)
                ? place.display_name.split(',').map(s => s.trim()).filter(Boolean)
                : [];

            const isProvinceLike = (str) => /^(Tỉnh|Thành phố)\s+/i.test(str) || ['Hà Nội', 'Hồ Chí Minh', 'Đà Nẵng', 'Hải Phòng', 'Cần Thơ', 'Đồng Nai', 'Bình Dương'].some(p => str.toLowerCase() === p.toLowerCase());
            const isDistrictLike = (str) => /^(Quận|Huyện|Thị xã|Thành phố)\s+/i.test(str);
            const isWardLike = (str) => /^(Phường|Xã|Thị trấn)\s+/i.test(str);
            const isHamletLike = (str) => /^(Khu phố|KP|Ấp|Thôn|Xóm|Tổ|Bản|Buôn|Sóc)\b/i.test(str);

            // 1. Tỉnh/Thành phố
            let city = addr.state || addr.province || '';
            if (!city && addr.city && isProvinceLike(addr.city)) {
                city = addr.city;
            }
            if (!city) {
                city = displayParts.find(p => isProvinceLike(p) && !isDistrictLike(p)) || addr.city || '';
            }

            // 2. Quận/Huyện (Tránh lấy nhầm Phường/Xã)
            let district = '';
            const districtCandidates = [addr.city_district, addr.district, addr.county, addr.town, addr.city];
            for (const c of districtCandidates) {
                if (c && c !== city && !isWardLike(c) && !isHamletLike(c)) {
                    district = c;
                    break;
                }
            }
            if (!district) {
                district = displayParts.find(p => p !== city && isDistrictLike(p) && !isWardLike(p)) || '';
            }

            // 3. Phường/Xã (Tránh lấy nhầm Khu phố / Ấp / Tổ)
            let ward = '';
            const wardCandidates = [addr.ward, addr.suburb, addr.village, addr.town, addr.quarter];
            for (const c of wardCandidates) {
                if (c && c !== city && c !== district && !isHamletLike(c) && !isDistrictLike(c)) {
                    ward = c;
                    break;
                }
            }
            if (!ward) {
                ward = displayParts.find(p => p !== city && p !== district && isWardLike(p)) || '';
            }

            // 4. Địa chỉ chi tiết (Số nhà + tên đường + Khu phố/Ấp/Thôn nếu có)
            const streetPart = [addr.house_number, addr.road].filter(Boolean).join(' ');
            const hamletPart = [addr.quarter, addr.neighbourhood, addr.hamlet].find(c => c && c !== ward && c !== district && c !== city) || '';
            const detailParts = [streetPart, hamletPart].filter(Boolean);

            let detailAddress = detailParts.join(', ');
            if (!detailAddress && displayParts.length > 0) {
                const firstPart = displayParts[0];
                if (firstPart !== ward && firstPart !== district && firstPart !== city) {
                    detailAddress = firstPart;
                }
            }

            return { detailAddress, ward, district, city };
        }

            if (shouldReverseGeocode) {
                fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${encodeURIComponent(fixedLat)}&lon=${encodeURIComponent(fixedLng)}&accept-language=vi`)
                    .then(res => res.json())
                    .then(place => {
                        if (!place || !place.address) return;
                        const parsed = parseNominatimVietnamAddress(place);

                        if (parsed.detailAddress) {
                            document.getElementById('Address').value = parsed.detailAddress;
                        }
                        if (parsed.city) {
                            document.getElementById('City').value = parsed.city;
                        }
                        if (parsed.ward) {
                            document.getElementById('Ward').value = parsed.ward;
                        }
                        if (getSelectedAddressLevel() === '3_level') {
                            document.getElementById('District').value = parsed.district;
                        }
                    })
                    .catch(err => console.error('Reverse geocode error:', err));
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

        if (mapSearchBtn) {
            mapSearchBtn.addEventListener('click', function () {
                const q = mapSearchInput.value.trim();
                if (!q) return;
                fetch(`https://nominatim.openstreetmap.org/search?format=jsonv2&limit=1&countrycodes=vn&accept-language=vi&q=${encodeURIComponent(q)}`)
                    .then(res => res.json())
                    .then(results => {
                        if (Array.isArray(results) && results.length > 0) {
                            updateMarkerAndFields(parseFloat(results[0].lat), parseFloat(results[0].lon), true);
                        } else {
                            showAlert('Không tìm thấy vị trí phù hợp trên bản đồ', 'warning');
                        }
                    })
                    .catch(() => showAlert('Lỗi tìm kiếm địa chỉ trên bản đồ', 'danger'));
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

                document.getElementById('Address').value = '<?php echo htmlspecialchars($user['Address'] ?? ''); ?>';
                document.getElementById('City').value = '<?php echo htmlspecialchars($user['City'] ?? ''); ?>';
                document.getElementById('District').value = '<?php echo htmlspecialchars($user['District'] ?? ''); ?>';
                document.getElementById('Ward').value = '<?php echo htmlspecialchars($user['Ward'] ?? ''); ?>';
                latInput.value = '<?php echo htmlspecialchars((string) $currentLat); ?>';
                lngInput.value = '<?php echo htmlspecialchars((string) $currentLng); ?>';

                const initLevel = '<?php echo htmlspecialchars($currentLevel); ?>';
                const targetRadio = document.querySelector(`.address-level-radio[value="${initLevel}"]`);
                if (targetRadio) targetRadio.checked = true;
                syncAddressLevelUI();
            });
        }

        if (saveAddressBtn) {
            saveAddressBtn.addEventListener('click', function () {
                const addressLevel = getSelectedAddressLevel();
                const address = document.getElementById('Address').value.trim();
                const city = document.getElementById('City').value.trim();
                const district = addressLevel === '3_level' ? document.getElementById('District').value.trim() : '';
                const ward = document.getElementById('Ward').value.trim();
                const latitude = latInput.value.trim();
                const longitude = lngInput.value.trim();

                if (!address) {
                    showAlert('Vui lòng nhập địa chỉ chi tiết', 'danger');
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

                const formData = new FormData();
                formData.append('AddressLevel', addressLevel);
                formData.append('Address', address);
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
                            const address = document.getElementById('Address').value.trim();
                            const city = document.getElementById('City').value.trim();
                            const district = addressLevel === '3_level' ? document.getElementById('District').value.trim() : '';
                            const ward = document.getElementById('Ward').value.trim();

                            const fullAddress = [];
                            if (address) fullAddress.push(address);
                            if (ward) fullAddress.push(ward);
                            if (addressLevel === '3_level' && district) fullAddress.push(district);
                            if (city) fullAddress.push(city);

                            const combinedAddress = fullAddress.join(', ');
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
