<?php 
include("../inc/top.php"); 

function getTrangThaiClass($tt){
    if($tt == 1) return 'badge bg-secondary';
    if($tt == 2) return 'badge bg-danger';
    if($tt == 3) return 'badge bg-warning text-dark';
    if($tt == 4) return 'badge bg-success';
    return 'badge bg-info';
}
?>

<div class="container-fluid">
    <h3 class="text-info">Quản Lý Đơn Hàng</h3>
    
    <?php if (empty($ds_donhang)): ?>
        <p class="alert alert-warning">Hiện chưa có đơn hàng nào.</p>
    <?php else: ?>
    
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Mã ĐH</th>
                <th>Khách hàng</th>
                <th>Ngày đặt</th>
                <th>Tổng tiền</th>
                <th>Tình trạng</th>
                <th>Cập nhật Tình trạng</th>
                <th>Hành động</th> </tr>
        </thead>
        <tbody>
            <?php foreach($ds_donhang as $dh): ?>
            <tr>
                <td><?php echo $dh['id']; ?></td>
                <td><?php echo $dh['tenkhachhang'] ?? 'Khách vãng lai'; ?></td>
                <td><?php echo date("d/m/Y H:i", strtotime($dh['ngay'])); ?></td>
                <td><?php echo number_format($dh['tongtien']) . "đ"; ?></td>
                <td>
                    <span class="<?php echo getTrangThaiClass($dh['tinhtrang']); ?>">
                        <?php echo $TRANG_THAI_DON_HANG[$dh['tinhtrang']] ?? 'Lỗi'; ?>
                    </span>
                </td>
                <td>
                    <form action="index.php" method="POST" class="d-flex">
                        <input type="hidden" name="action" value="capnhat">
                        <input type="hidden" name="iddh" value="<?php echo $dh['id']; ?>">
                        <select name="tinhtrang_moi" class="form-select form-select-sm me-2">
                            <?php foreach ($TRANG_THAI_DON_HANG as $ma => $ten): ?>
                                <option value="<?php echo $ma; ?>" 
                                        <?php echo ($ma == $dh['tinhtrang']) ? 'selected' : ''; ?>>
                                    <?php echo $ten; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-sm btn-primary">Cập nhật</button>
                    </form>
                </td>
                <td>
                    <a href="index.php?action=in&iddh=<?php echo $dh['id']; ?>" target="_blank" class="btn btn-sm btn-info w-100">
                        <i class="align-middle" data-feather="printer"></i> In
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <?php endif; ?>
</div>

<?php include("../inc/bottom.php"); ?>