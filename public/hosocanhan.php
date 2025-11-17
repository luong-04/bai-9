<?php 
include("inc/top.php");
// Kiểm tra xem khách hàng đã đăng nhập chưa
if (!isset($_SESSION['khachhang'])) {
    echo "<div class='alert alert-danger'>Bạn cần đăng nhập để xem hồ sơ cá nhân.</div>";
    // Chuyển hướng hoặc dừng thực thi
    exit();
}

$kh = $_SESSION['khachhang']; // Lấy thông tin khách hàng hiện tại
$hoten_hientai = $kh['hoten'] ?? '';
$email_hientai = $kh['email'] ?? '';
$sodt_hientai = $kh['sodienthoai'] ?? '';

// Giả định $thongbao là biến thông báo được Controller (index.php) truyền sang
$thongbao = $thongbao ?? '';
?>

<div class="container mt-5">
    <h3 class="text-primary mb-4">Cập Nhật Hồ Sơ Cá Nhân</h3>

    <?php if (!empty($thongbao)): ?>
        <div class="alert alert-info"><?php echo $thongbao; ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="index.php" method="POST">
                <input type="hidden" name="action" value="capnhathoso">
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email (Không thể thay đổi)</label>
                    <input type="email" class="form-control" id="email" value="<?php echo htmlspecialchars($email_hientai); ?>" disabled>
                </div>

                <div class="mb-3">
                    <label for="hoten" class="form-label">Họ và Tên</label>
                    <input type="text" class="form-control" id="hoten" name="hoten" 
                           value="<?php echo htmlspecialchars($hoten_hientai); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="sodt" class="form-label">Số Điện Thoại</label>
                    <input type="text" class="form-control" id="sodt" name="sodt" 
                           value="<?php echo htmlspecialchars($sodt_hientai); ?>" required>
                </div>

                <hr>
                
                <div class="mb-3">
                    <label for="matkhau_moi" class="form-label">Mật khẩu mới (Để trống nếu không muốn thay đổi)</label>
                    <input type="password" class="form-control" id="matkhau_moi" name="matkhau_moi" 
                           placeholder="Nhập mật khẩu mới">
                    <small class="form-text text-muted">Mật khẩu sẽ được mã hóa MD5 trước khi lưu.</small>
                </div>
                
                <button type="submit" class="btn btn-primary mt-3">Lưu Thay Đổi</button>
                <a href="index.php" class="btn btn-secondary mt-3">Hủy</a>
            </form>
        </div>
    </div>
</div>
<?php include("inc/bottom.php"); ?>