<?php include("inc/top.php"); ?>

<div class="container my-5">
    <h3 class="text-info">Lịch Sử Mua Hàng</h3>
    <p>Xin chào, <strong><?php echo $_SESSION["khachhang"]["hoten"]; ?></strong></p>
    
    <?php if (empty($ds_donhang)): ?>
        <p class="alert alert-info">Bạn chưa có đơn hàng nào.</p>
    <?php else: ?>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Mã ĐH</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Tình trạng</th>
                    <th>Chi tiết</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($ds_donhang as $dh): ?>
                <tr>
                    <td><?php echo $dh['id']; ?></td>
                    <td><?php echo date("d/m/Y H:i", strtotime($dh['ngay'])); ?></td>
                    <td><?php echo number_format($dh['tongtien']) . "đ"; ?></td>
                    <td>
                        <span class="badge <?php 
                            if($dh['tinhtrang'] == 1) echo 'bg-secondary';
                            else if($dh['tinhtrang'] == 2) echo 'bg-danger';
                            else if($dh['tinhtrang'] == 3) echo 'bg-warning text-dark';
                            else echo 'bg-success';
                        ?>">
                            <?php echo $TRANG_THAI_DON_HANG[$dh['tinhtrang']] ?? 'Lỗi'; ?>
                        </span>
                    </td>
                    <td>
                        <a href="index.php?action=chitietdonhang&id=<?php echo $dh['id']; ?>" class="btn btn-sm btn-info">Xem chi tiết</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include("inc/bottom.php"); ?>