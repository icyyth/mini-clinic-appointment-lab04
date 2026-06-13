<h2>Đặt lịch hẹn khám bệnh</h2>
<?php if($err = ($errors['_global'] ?? '')): ?> <div class="alert alert-error"><?= h($err) ?></div> <?php endif; ?>

<form action="/appointments" method="POST">
    <div class="honeypot"><input type="text" name="website"></div>
    
    <label>Họ tên bệnh nhân:</label>
    <input type="text" name="name" value="<?= h($old['name']??'') ?>">
    <div class="error"><?= $errors['name']??'' ?></div>

    <label>Số điện thoại:</label> <!-- Mới thêm -->
    <input type="text" name="phone" value="<?= h($old['phone']??'') ?>">
    <div class="error"><?= $errors['phone']??'' ?></div>

    <label>Email:</label>
    <input type="text" name="email" value="<?= h($old['email']??'') ?>">
    <div class="error"><?= $errors['email']??'' ?></div>

    <label>Chuyên khoa cần khám:</label>
    <?php $specialties = isset($specialties) && is_array($specialties) ? $specialties : []; ?>
    <select name="specialty">
        <option value="">-- Chọn chuyên khoa --</option>
        <?php foreach($specialties as $s): ?> 
            <option value="<?= $s ?>" <?= ($old['specialty']??'')==$s?'selected':'' ?>><?= $s ?></option> 
        <?php endforeach; ?>
    </select>
    <div class="error"><?= $errors['specialty']??'' ?></div>

    <button type="submit">Xác nhận đặt lịch</button>
</form>