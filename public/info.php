<?php 
// Kiểm tra xem khách hàng đã đăng nhập chưa
if(!isset($_SESSION["khachhang"])){
    header("Location: index.php?action=dangnhap");
    exit();
}

$khachhang = $_SESSION["khachhang"];

// Khởi tạo Model nếu chưa được khởi tạo ở Controller (nên khởi tạo ở Controller)
if (!isset($dh)) {
    require_once("../model/donhang.php");
    $dh = new DONHANG();
}

// Gọi hàm lấy danh sách đơn hàng của khách hàng (Sử dụng hàm laydonhangtheokhachhang() trong model/donhang.php)
$ds_donhang_all = $dh->laydonhangtheokhachhang($khachhang['id']);

// Lọc đơn hàng:
$donhang_dangky = array_filter($ds_donhang_all, function($dh) {
    return $dh['tinhtrang'] == 1; // Tình trạng 1: Đã đăng ký (chờ thanh toán/xử lý)
});

$donhang_lichsu = array_filter($ds_donhang_all, function($dh) {
    // Lich sử là các đơn đã giao hàng (4) hoặc bị hủy (2)
    return $dh['tinhtrang'] == 4 || $dh['tinhtrang'] == 2 || $dh['tinhtrang'] == 3; 
});

// Định nghĩa trạng thái đơn hàng để hiển thị
$TRANG_THAI_DON_HANG = [
    1 => 'Đã đăng ký (Chờ xử lý)',
    2 => 'Đã hủy đơn hàng',
    3 => 'Đang giao hàng',
    4 => 'Đã thanh toán/Hoàn thành'
];

include("inc/top.php"); 
?>

<br><br>
<div class="container">  
    <div class="row"> 
        <h3 class="text-info">Thông Tin Cá Nhân</h3>  
        <div class="col-md-5">
            <h4 class="text-secondary">Chi tiết Tài khoản</h4>
            <table class="table table-bordered">
                <tr>
                    <th>Họ và Tên:</th>
                    <td><?php echo $khachhang['hoten']; ?></td>
                </tr>
                <tr>
                    <th>Email:</th>
                    <td><?php echo $khachhang['email']; ?></td>
                </tr>
                <tr>
                    <th>Số Điện Thoại:</th>
                    <td><?php echo $khachhang['sodienthoai']; ?></td>
                </tr>
                <tr>
                    <th>Trạng thái:</th>
                    <td><?php echo $khachhang['trangthai'] == 1 ? 'Hoạt động' : 'Khóa'; ?></td>
                </tr>
            </table>
            <a href="index.php?action=hoso" class="btn btn-primary">Cập nhật thông tin</a>
        </div>

        <div class="col-md-7">
            <h4 class="text-warning mt-3 mt-md-0">Đơn Hàng Chờ Thanh Toán (Tình trạng: 1)</h4>
            <?php if (!empty($donhang_dangky)): ?>
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>Mã ĐH</th>
                            <th>Ngày đặt</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($donhang_dangky as $dh): ?>
                        <tr>
                            <td>#<?php echo $dh['id']; ?></td>
                            <td><?php echo date("d/m/Y", strtotime($dh['ngay'])); ?></td>
                            <td><?php echo number_format($dh['tongtien']) . "đ"; ?></td>
                            <td><span class="badge bg-secondary"><?php echo $TRANG_THAI_DON_HANG[$dh['tinhtrang']]; ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="alert alert-light">Không có đơn hàng nào đang chờ xử lý.</p>
            <?php endif; ?>

            <hr>
            
            <h4 class="text-success mt-4">Lịch Sử Mua Hàng (Đã giao hàng/Đã hủy)</h4>
            <?php if (!empty($donhang_lichsu)): ?>
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>Mã ĐH</th>
                            <th>Ngày đặt</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($donhang_lichsu as $dh): ?>
                        <tr>
                            <td>#<?php echo $dh['id']; ?></td>
                            <td><?php echo date("d/m/Y", strtotime($dh['ngay'])); ?></td>
                            <td><?php echo number_format($dh['tongtien']) . "đ"; ?></td>
                            <td>
                                <span class="badge <?php echo $dh['tinhtrang'] == 4 ? 'bg-success' : ($dh['tinhtrang'] == 2 ? 'bg-danger' : 'bg-warning text-dark'); ?>">
                                    <?php echo $TRANG_THAI_DON_HANG[$dh['tinhtrang']]; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="alert alert-light">Lịch sử mua hàng của bạn trống.</p>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php include("inc/bottom.php"); ?>