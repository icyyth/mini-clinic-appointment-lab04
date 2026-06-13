<h2>Đăng nhập nhân viên</h2>
<?php if(!empty($error)): ?> <div class="alert alert-error"><?= h($error) ?></div> <?php endif; ?>
<form action="/login" method="POST">
    <label>Email:</label><input type="text" name="email" value="<?= h($old['email']??'') ?>">
    <label>Mật khẩu:</label><input type="password" name="password">
    <button type="submit">Đăng nhập</button>
</form>
<p><small>Tài khoản mẫu: admin@clinic.com / 123456</small></p>