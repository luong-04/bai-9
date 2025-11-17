<?php include("inc/top.php"); ?>

<div class="container my-5">
    <h3 class="text-primary mb-4">Chi Tiết Đơn Hàng #<?php echo $donhang_ct['id']; ?></h3>
    
    <?php if (empty($donhang_ct)): ?>
        <p class="alert alert-danger">Không tìm thấy đơn hàng này.</p>
        <a href="index.php?action=lichsumuahang" class="btn btn-secondary">Quay lại lịch sử mua hàng</a>
    <?php else: ?>

    <div class="row">
        <div class="col-md-5">
            <h4 class="text-secondary">Thông tin chung</h4>
            <table class="table table-bordered table-sm">
                <tr>
                    <th>Ngày đặt:</th>
                    <td><?php echo date("d/m/Y H:i", strtotime($donhang_ct['ngay'])); ?></td>
                </tr>
                <tr>
                    <th>Tổng tiền:</th>
                    <td class="text-danger fw-bold"><?php echo number_format($donhang_ct['tongtien']) . "đ"; ?></td>
                </tr>
                <tr>
                    <th>Tình trạng:</th>
                    <td>
                        <span class="badge bg-primary">
                            <?php echo $TRANG_THAI_DON_HANG[$donhang_ct['tinhtrang']] ?? 'Lỗi'; ?>
                        </span>
                    </td>
                </tr>
                <tr>
                    <th>Địa chỉ GH:</th>
                    <td><?php echo htmlspecialchars($donhang_ct['diachigiaohang']); ?></td>
                </tr>
                <tr>
                    <th>SĐT GH:</th>
                    <td><?php echo htmlspecialchars($donhang_ct['sdtgiaohang']); ?></td>
                </tr>
            </table>
        </div>

        <div class="col-md-7">
            <h4 class="text-secondary">Thông tin Khách hàng</h4>
            <table class="table table-bordered table-sm">
                <tr>
                    <th>Tên khách hàng:</th>
                    <td><?php echo htmlspecialchars($donhang_ct['tenkhachhang']); ?></td>
                </tr>
                <tr>
                    <th>Email:</th>
                    <td><?php echo htmlspecialchars($donhang_ct['emailkhachhang']); ?></td>
                </tr>
                <tr>
                    <th>SĐT liên hệ:</th>
                    <td><?php echo htmlspecialchars($donhang_ct['sodienthoai']); ?></td>
                </tr>
                <tr>
                    <td colspan="2">
                        <p class="mt-2 text-muted fst-italic">Ghi chú: <?php echo htmlspecialchars($donhang_ct['ghichu'] ?? 'Không có'); ?></p>
                    </td>
                </tr>
            </table>
        </div>
    </div>
    
    <hr>

    <h4 class="text-secondary mt-4">Danh sách Mặt hàng</h4>
    <?php if (!empty($ds_mathang_ct)): ?>
    <table class="table table-bordered table-striped">
        <thead class="table-info">
            <tr>
                <th>Mặt hàng</th>
                <th>Số lượng</th>
                <th>Đơn giá</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($ds_mathang_ct as $item): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['tenmathang']); ?></td>
                <td><?php echo $item['soluong']; ?></td>
                <td><?php echo number_format($item['dongia']) . "đ"; ?></td>
                <td class="fw-bold"><?php echo number_format($item['thanhtien']) . "đ"; ?></td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="3" class="text-end fw-bold">TỔNG CỘNG:</td>
                <td class="fw-bold text-danger"><?php echo number_format($donhang_ct['tongtien']) . "đ"; ?></td>
            </tr>
        </tbody>
    </table>
    <?php else: ?>
        <p class="alert alert-warning">Đơn hàng không có mặt hàng nào.</p>
    <?php endif; ?>
    
    <a href="index.php?action=lichsumuahang" class="btn btn-secondary mt-3">Quay lại lịch sử mua hàng</a>

    <?php endif; ?>
</div>

<?php include("inc/bottom.php"); ?>