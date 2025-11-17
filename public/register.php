<?php 
// Sửa lại đường dẫn include cho đúng với cấu trúc thư mục của bạn
include("inc/top.php"); 
?>

<div class="container my-5">
    <h3 class="text-center text-info">Đăng Ký Tài Khoản Khách Hàng</h3>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <?php if(isset($error_message)): ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <form action="index.php?action=xldangky" method="POST">
                
                <div class="mb-3">
                    <label for="hoten" class="form-label">Họ và Tên:</label>
                    <input type="text" class="form-control" id="hoten" name="txthoten" required>
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email:</label>
                    <input type="email" class="form-control" id="email" name="txtemail" required>
                </div>
                
                <div class="mb-3">
                    <label for="sodt" class="form-label">Số Điện Thoại:</label>
                    <input type="tel" class="form-control" id="sodt" name="txtsodt" pattern="[0-9]{10,12}" required>
                    <small class="form-text text-muted">Vui lòng nhập số điện thoại hợp lệ (10-12 số).</small>
                </div>
                
                <div class="mb-3">
                    <label for="matkhau" class="form-label">Mật khẩu:</label>
                    <input type="password" class="form-control" id="matkhau" name="txtmatkhau" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Đăng ký</button>
                <p class="mt-3">
                    Đã có tài khoản? <a href="index.php?action=dangnhap">Đăng nhập ngay</a>
                </p>
            </form>
        </div>
    </div>
</div>

<?php include("inc/bottom.php"); ?>