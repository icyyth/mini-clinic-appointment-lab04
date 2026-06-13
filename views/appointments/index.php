<h2>Danh sách lịch hẹn đã đăng ký</h2>
<?php if(!empty($success)): ?> <div class="alert alert-success"><?= h($success) ?></div> <?php endif; ?>

<table>
    <thead>
        <tr>
            <th>Bệnh nhân</th>
            <th>SĐT</th> <!-- Mới thêm -->
            <th>Chuyên khoa</th>
            <th>Thời gian đăng ký</th>
        </tr>
    </thead>
    <tbody>
        <?php if(empty($items)): ?>
            <tr><td colspan="4" style="text-align:center">Chưa có lịch hẹn nào.</td></tr>
        <?php else: ?>
            <?php foreach($items as $i): ?> 
            <tr>
                <td><?= h($i['name']) ?></td>
                <td><?= h($i['phone']) ?></td> <!-- Mới thêm -->
                <td><?= h($i['specialty']) ?></td>
                <td><?= h($i['created_at']) ?></td>
            </tr> 
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>