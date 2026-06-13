<h2>Bảng điều khiển (Dashboard)</h2>
<?php if (!empty($success)): ?> <div class="alert alert-success"><?= h($success) ?></div> <?php endif; ?>
<p>Chào mừng bác sĩ, <strong><?= h($_SESSION['user_name']) ?></strong></p>
<pre style="background:#eee; padding:15px; margin-top:20px"><?php print_r($_SESSION); ?></pre>