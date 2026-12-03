<!-- User Form Fields -->
<div class="mb-3">
    <label for="name" class="form-label">Họ và tên <span class="text-danger">*</span></label>
    <input type="text" class="form-control" id="name" name="Name" required
        oninvalid="this.setCustomValidity('Vui lòng nhập họ và tên')" oninput="this.setCustomValidity('')"
        value="<?= $user['Name'] ?? '' ?>">
</div>

<div class="mb-3">
    <label for="phone" class="form-label">Số điện thoại <span class="text-danger">*</span></label>
    <input type="tel" class="form-control" id="phone" name="Phone"
        oninvalid="this.setCustomValidity('Vui lòng nhập số điện thoại')" oninput="this.setCustomValidity('')" required
        value="<?= $user['Phone'] ?? '' ?>">
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
    <?php if (isset($isEditMode) && $isEditMode): ?>
        <input type="email" class="form-control bg-light" id="email" readonly tabindex="-1"
            value="<?= htmlspecialchars($user['Email'] ?? '') ?>">
        <input type="hidden" name="Email" value="<?= htmlspecialchars($user['Email'] ?? '') ?>">
        <div class="form-text text-muted"><i class="fas fa-lock me-1"></i>Email không thể thay đổi.</div>
    <?php else: ?>
        <input type="email" class="form-control" id="email" name="Email" required
            oninvalid="this.setCustomValidity('Vui lòng nhập email')" oninput="this.setCustomValidity('')"
            value="<?= htmlspecialchars($user['Email'] ?? '') ?>">
        <div class="form-text">Email sẽ được sử dụng làm tên đăng nhập.</div>
    <?php endif; ?>
</div>

<div class="mb-3">
    <label for="role" class="form-label">Vai trò <span class="text-danger">*</span></label>
    <select class="form-select" id="role" name="Role" <?php if (isset($isEditMode) && $isEditMode)
        echo 'disabled' ?>
            required>
            <option value="user" <?= isset($user['Role']) && $user['Role'] == 'user' ? 'selected' : '' ?>>Khách hàng</option>
        <option value="admin" <?= isset($user['Role']) && $user['Role'] == 'admin' ? 'selected' : '' ?>>Admin
        </option>
    </select>
</div>

<?php if (!$isEditMode): ?>
    <div class="mb-3">
        <label for="new_password" class="form-label">Mật khẩu</label>
        <div class="input-group">
            <input type="password" class="form-control" id="password" name="Password">
            <button class="btn btn-outline-secondary" type="button" id="toggle-password">
                <i class="fas fa-eye"></i>
            </button>
        </div>
    </div>
<?php endif; ?>

<!-- < ?php if (isset($isEditMode) && $isEditMode): ?>
    <div class="mb-3">
        <label for="status" class="form-label">Trạng thái <span class="text-danger">*</span></label>
        <select class="form-select" id="status" name="status" required>
            <option value="1" < ?= isset($user['Status']) && $user['Status'] == 1 ? 'selected' : '' ?>>Hoạt động</option>
            <option value="0" < ?= isset($user['Status']) && $user['Status'] == 0 ? 'selected' : '' ?>>Khóa</option>
        </select>
    </div>
    
< ?php endif; ?> -->

<!-- Address Fields -->
<?php if (!isset($isEditMode) || !$isEditMode): ?>
<!-- Form thêm mới: địa chỉ đầy đủ với bản đồ -->
<hr>
<h6 class="fw-semibold mb-3">Địa chỉ mặc định</h6>

<div class="mb-3">
    <label class="form-label fw-semibold d-block mb-2">Hình thức phân cấp địa chỉ:</label>
    <div class="d-flex flex-wrap gap-4">
        <div class="form-check">
            <input class="form-check-input" type="radio" name="AddressLevel" id="addUserLevel2" value="2_level">
            <label class="form-check-label" for="addUserLevel2">
                Địa chỉ 2 cấp (Tỉnh/Thành - Phường/Xã)
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="AddressLevel" id="addUserLevel3" value="3_level" checked>
            <label class="form-check-label" for="addUserLevel3">
                Địa chỉ 3 cấp (Tỉnh/Thành - Quận/Huyện - Phường/Xã)
            </label>
        </div>
    </div>
</div>

<!-- Chọn địa chỉ bằng bản đồ -->
<!-- <div class="mb-3 p-3 bg-light rounded border">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
        <span class="fw-semibold">
            <i class="fas fa-map-marked-alt me-1 text-danger"></i> Chọn địa chỉ bằng bản đồ
        </span>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-secondary" id="addUserToggleMapBtn">
                <i class="fas fa-map me-1"></i> Mở / Ẩn bản đồ
            </button>
            <button type="button" class="btn btn-sm btn-outline-danger" id="addUserLocateMeBtn">
                <i class="fas fa-crosshairs me-1"></i> Vị trí hiện tại
            </button>
        </div>
    </div>
    <div id="addUserMapWrapper" style="display: none;">
        <div class="input-group input-group-sm mb-2">
            <input type="text" class="form-control" id="addUserMapSearchInput"
                placeholder="Tìm đường, phường/xã, thành phố trên bản đồ...">
            <button type="button" class="btn btn-outline-primary" id="addUserMapSearchBtn">
                <i class="fas fa-search me-1"></i> Tìm
            </button>
        </div>
        <div id="addUserMapCanvas" style="height: 260px; width: 100%; border-radius: 6px; z-index: 1;"></div>
        <div class="mt-2 small text-muted">
            <span id="addUserMapCoordsPreview">Nhấp vào bản đồ hoặc kéo ghim để chọn vị trí</span>
        </div>
    </div>
    <input type="hidden" id="addUserLatitude" name="Latitude" value="">
    <input type="hidden" id="addUserLongitude" name="Longitude" value="">
</div> -->

<div class="row mb-3">
    <div class="col-12">
        <div class="form-floating">
            <input type="text" class="form-control" id="addUserHouseNumber" name="HouseNumberGroup"
                placeholder="Số nhà / Số căn hộ">
            <label for="addUserHouseNumber">Số nhà / Số căn hộ</label>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-12">
        <div class="form-floating">
            <input type="text" class="form-control" id="address" name="Address" placeholder="Đường, Khu phố">
            <label for="address">Đường, Khu phố</label>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-4 mb-3 mb-md-0" id="addUserCityCol">
        <div class="form-floating">
            <input type="text" class="form-control" id="city" name="City" placeholder="Tỉnh/Thành phố">
            <label for="city">Tỉnh/Thành phố</label>
        </div>
    </div>
    <div class="col-md-4 mb-3 mb-md-0" id="addUserDistrictCol">
        <div class="form-floating">
            <input type="text" class="form-control" id="district" name="District" placeholder="Quận/Huyện">
            <label for="district">Quận/Huyện</label>
        </div>
    </div>
    <div class="col-md-4" id="addUserWardCol">
        <div class="form-floating">
            <input type="text" class="form-control" id="ward" name="Ward" placeholder="Phường/Xã">
            <label for="ward">Phường/Xã</label>
        </div>
    </div>
</div>

<?php else: ?>
<!-- Form chỉnh sửa: giữ ô địa chỉ cũ (chỉ hiển thị, không cho sửa trực tiếp) -->
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Địa chỉ chi tiết</label>
        <input type="text" class="form-control" id="address" name="Address" value="<?= htmlspecialchars($user['Address'] ?? '') ?>">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Tỉnh/Thành phố</label>
        <input type="text" class="form-control" id="city" name="City" value="<?= htmlspecialchars($user['City'] ?? '') ?>">
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Quận/Huyện</label>
        <input type="text" class="form-control" id="district" name="District" value="<?= htmlspecialchars($user['District'] ?? '') ?>">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Phường/Xã</label>
        <input type="text" class="form-control" id="ward" name="Ward" value="<?= htmlspecialchars($user['Ward'] ?? '') ?>">
    </div>
</div>
<?php endif; ?>