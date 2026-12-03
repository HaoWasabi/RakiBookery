<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Thêm người dùng mới</h1>
        <a href="javascript:history.back()" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Quay lại
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form id="user-form">
                <?php
                $isEditMode = false;
                include __DIR__ . '/partials/user-form-fields.php';
                ?>

                <hr>

                <div class="d-flex justify-content-end gap-2">
                    <a href="/admin/users" class="btn btn-secondary me-2">Hủy</a>
                    <button type="submit" id="submitBtn" class="btn btn-primary">
                        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"
                            id="submitSpinner"></span>
                        <span id="submitText">Thêm người dùng</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('user-form');
        const submitBtn = document.getElementById('submitBtn');
        const submitSpinner = document.getElementById('submitSpinner');
        const submitText = document.getElementById('submitText');
        const passwordInput = document.getElementById('password');
        const emailInput = document.getElementById('email');
        const phoneInput = document.getElementById('phone');
        document.getElementById('name').focus();

        const phoneRegex = /^(?:\+84|0)([0-9]{9})$/;

        // Toggle password visibility
        document.getElementById('toggle-password').addEventListener('click', function () {
            togglePasswordVisibility(passwordInput, this);
        });

        function togglePasswordVisibility(input, button) {
            if (input.type === 'password') {
                input.type = 'text';
                button.innerHTML = '<i class="fas fa-eye-slash"></i>';
            } else {
                input.type = 'password';
                button.innerHTML = '<i class="fas fa-eye"></i>';
            }
        }

        // Form validation and submission
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            // Reset previous validation errors
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            document.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

            let isValid = true;

            // Check required fields
            const requiredFields = form.querySelectorAll('[required]');
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    showInvalidFeedback(field, 'Trường này không được để trống');
                    isValid = false;
                }
            });

            if (phoneInput.value && !phoneRegex.test(phoneInput.value)) {
                showInvalidFeedback(phoneInput, 'Số điện thoại không hợp lệ');
                isValid = false;
            }

            // Validate password length
            if (passwordInput.value.length < 6) {
                showInvalidFeedback(passwordInput, 'Mật khẩu phải có ít nhất 6 ký tự');
                isValid = false;
            }

            // Validate email format
            const emailRegex = /^(?!.*\.\.)[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
            if (emailInput.value && !emailRegex.test(emailInput.value)) {
                showInvalidFeedback(emailInput, 'Email không hợp lệ');
                isValid = false;
            }

            if (!isValid) {
                return;
            }

            // Show confirmation dialog
            showConfirmation(
                'Xác nhận thêm mới',
                'Bạn có chắc chắn muốn thêm người dùng mới này?',
                function () {
                    // Show loading state
                    submitBtn.disabled = true;
                    submitSpinner.classList.remove('d-none');
                    submitText.textContent = 'Đang xử lý...';

                    const formData = new FormData(form);

                    // Ghép HouseNumberGroup + Address thành Address hoàn chỉnh
                    formData.set('Address', buildCombinedAddress());
                    formData.delete('HouseNumberGroup');

                    // Trim all text inputs and textareas before submission
                    for (const [key, value] of [...formData.entries()]) {
                        if (typeof value === 'string') {
                            formData.set(key, value.trim());
                        }
                    }

                    fetch('/api/users/add', {
                        method: 'POST',
                        body: formData
                    })
                        .then(response => response.json())
                        .then(data => {
                            // Hide loading state
                            submitBtn.disabled = false;
                            submitSpinner.classList.add('d-none');
                            submitText.textContent = 'Thêm người dùng';

                            if (data.success) {
                                Swal.fire({
                                    title: 'Thành công',
                                    text: data.message,
                                    icon: 'success',
                                    confirmButtonText: 'Quay về danh sách',
                                    confirmButtonColor: '#3085d6'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.location.href = '/admin/users';
                                    }
                                });
                            } else {
                                if (data.error === 'phone_exists') {
                                    showInvalidFeedback(phoneInput, 'Số điện thoại này đã được sử dụng bởi người dùng khác');
                                } else if (data.error === 'email_exists') {
                                    showInvalidFeedback(emailInput, 'Email này đã được sử dụng bởi người dùng khác');
                                } else {
                                    showError('Lỗi', data.message);
                                }
                            }
                        })
                        .catch(error => {
                            // Hide loading state
                            submitBtn.disabled = false;
                            submitSpinner.classList.add('d-none');
                            submitText.textContent = 'Thêm người dùng';

                            showError('Lỗi', 'Đã xảy ra lỗi khi xử lý yêu cầu. Vui lòng thử lại sau.');
                            console.error('Error:', error);
                        });
                }
            );
        });

        /*         function showError(element, message) {
                    if (typeof element === 'string') {
                        // Use SweetAlert2 if available
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                title: element,
                                text: message,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        } else {
                            // Fallback to alert
                            alert(message);
                        }
                        return;
                    }
        
                    // Field-specific error
                    element.classList.add('is-invalid');
        
                    const feedback = document.createElement('div');
                    feedback.className = 'invalid-feedback';
                    feedback.textContent = message;
        
                    element.parentNode.appendChild(feedback);
                } */

        function showConfirmation(title, message, confirmCallback) {
            // Use SweetAlert2 if available
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: title,
                    text: message,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Xác nhận',
                    cancelButtonText: 'Hủy'
                }).then((result) => {
                    if (result.isConfirmed) {
                        confirmCallback();
                    }
                });
            } else {
                // Fallback to native confirm
                if (confirm(message)) {
                    confirmCallback();
                }
            }
        }

        function showSuccess(title, message) {
            // Use SweetAlert2 if available
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: title,
                    text: message,
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            } else {
                // Fallback to alert
                alert(message);
            }
        }
        // ── Địa chỉ: radio cấp + bản đồ ───────────────────────────────
        const levelRadios = document.querySelectorAll('input[name="AddressLevel"]');
        const districtCol = document.getElementById('addUserDistrictCol');

        function getAddressLevel() {
            const r = document.querySelector('input[name="AddressLevel"]:checked');
            return r ? r.value : '3_level';
        }

        function syncAddressLevelUI() {
            if (districtCol) {
                districtCol.style.display = getAddressLevel() === '2_level' ? 'none' : '';
            }
        }

        levelRadios.forEach(r => r.addEventListener('change', syncAddressLevelUI));
        syncAddressLevelUI();

        // Bản đồ
        let addUserMap = null;
        let addUserMarker = null;
        const latInput = document.getElementById('addUserLatitude');
        const lngInput = document.getElementById('addUserLongitude');
        const coordsPreview = document.getElementById('addUserMapCoordsPreview');
        const mapWrapper = document.getElementById('addUserMapWrapper');

        document.getElementById('addUserToggleMapBtn').addEventListener('click', function () {
            const isHidden = mapWrapper.style.display === 'none' || mapWrapper.style.display === '';
            mapWrapper.style.display = isHidden ? 'block' : 'none';

            if (isHidden) {
                // Chờ browser reflow xong rồi mới init/invalidate
                requestAnimationFrame(function () {
                    requestAnimationFrame(function () {
                        if (!addUserMap) {
                            addUserMap = L.map('addUserMapCanvas').setView([10.9447, 106.8243], 13);
                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                attribution: '&copy; OpenStreetMap'
                            }).addTo(addUserMap);
                            addUserMap.on('click', function (e) {
                                updateAddUserMarker(e.latlng.lat, e.latlng.lng, true);
                            });
                        } else {
                            addUserMap.invalidateSize();
                        }
                    });
                });
            }
        });

        document.getElementById('addUserLocateMeBtn').addEventListener('click', function () {
            if (!navigator.geolocation) { alert('Trình duyệt không hỗ trợ định vị.'); return; }
            navigator.geolocation.getCurrentPosition(
                pos => {
                    if (!addUserMap) document.getElementById('addUserToggleMapBtn').click();
                    setTimeout(() => updateAddUserMarker(pos.coords.latitude, pos.coords.longitude), 300);
                },
                () => alert('Không thể lấy vị trí hiện tại.')
            );
        });

        document.getElementById('addUserMapSearchBtn').addEventListener('click', handleAddUserSearch);
        document.getElementById('addUserMapSearchInput').addEventListener('keydown', function (e) {
            if (e.key === 'Enter') { e.preventDefault(); handleAddUserSearch(); }
        });

        async function handleAddUserSearch() {
            const q = document.getElementById('addUserMapSearchInput').value.trim();
            if (!q) return;
            const url = `https://nominatim.openstreetmap.org/search?format=jsonv2&limit=3&countrycodes=vn&accept-language=vi&q=${encodeURIComponent(q)}`;
            try {
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                const results = await res.json();
                if (results.length > 0) {
                    updateAddUserMarker(parseFloat(results[0].lat), parseFloat(results[0].lon), true);
                } else {
                    alert('Không tìm thấy địa điểm.');
                }
            } catch (e) { alert('Lỗi tìm kiếm địa điểm.'); }
        }

        async function updateAddUserMarker(lat, lng, reverseGeocode = false) {
            // Nếu map chưa được mở, mở wrapper trước
            if (!addUserMap || mapWrapper.style.display === 'none') {
                mapWrapper.style.display = 'block';
                await new Promise(resolve => {
                    requestAnimationFrame(() => {
                        requestAnimationFrame(() => {
                            if (!addUserMap) {
                                addUserMap = L.map('addUserMapCanvas').setView([10.9447, 106.8243], 13);
                                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                    attribution: '&copy; OpenStreetMap'
                                }).addTo(addUserMap);
                                addUserMap.on('click', function (e) {
                                    updateAddUserMarker(e.latlng.lat, e.latlng.lng, true);
                                });
                            } else {
                                addUserMap.invalidateSize();
                            }
                            resolve();
                        });
                    });
                });
            }

            latInput.value = parseFloat(lat).toFixed(7);
            lngInput.value = parseFloat(lng).toFixed(7);
            coordsPreview.textContent = `Tọa độ: ${latInput.value}, ${lngInput.value}`;

            if (!addUserMarker) {
                addUserMarker = L.marker([lat, lng], { draggable: true }).addTo(addUserMap);
                addUserMarker.on('dragend', function () {
                    const p = addUserMarker.getLatLng();
                    updateAddUserMarker(p.lat, p.lng, true);
                });
            } else {
                addUserMarker.setLatLng([lat, lng]);
            }
            addUserMap.setView([lat, lng], 16);

            if (reverseGeocode) {
                try {
                    const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}&accept-language=vi`, { headers: { 'Accept': 'application/json' } });
                    if (res.ok) {
                        const place = await res.json();
                        const addr = place.address || {};
                        const street = [addr.house_number, addr.road].filter(Boolean).join(' ');
                        if (street) document.getElementById('address').value = street;
                        const ward = addr.ward || addr.suburb || addr.village || addr.town || '';
                        const district = addr.city_district || addr.district || addr.county || '';
                        const city = addr.state || addr.province || '';
                        if (ward) document.getElementById('ward').value = ward;
                        if (city) document.getElementById('city').value = city;
                        const level = getAddressLevel();
                        if (level === '3_level') {
                            if (district) document.getElementById('district').value = district;
                            else {
                                document.getElementById('addUserLevel2').checked = true;
                                syncAddressLevelUI();
                            }
                        }
                    }
                } catch (e) { /* silent */ }
            }
        }

        function buildCombinedAddress() {
            const houseEl = document.getElementById('addUserHouseNumber');
            const streetEl = document.getElementById('address');
            if (houseEl && houseEl.value.trim()) {
                return houseEl.value.trim() + (streetEl.value.trim() ? ', ' + streetEl.value.trim() : '');
            }
            return streetEl ? streetEl.value.trim() : '';
        }

    });
</script>