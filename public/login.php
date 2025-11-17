<?php include("inc/top.php"); ?>

<div class="container my-5">
    <h3 class="text-center text-info">Đăng Nhập Khách Hàng</h3>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <?php if(isset($error_message)): ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <form action="index.php?action=xldangnhap" method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label">Email:</label>
                    <input type="email" class="form-control" id="email" name="txtemail" required>
                </div>
                <div class="mb-3">
                    <label for="matkhau" class="form-label">Mật khẩu:</label>
                    <input type="password" class="form-control" id="matkhau" name="txtmatkhau" required>
                </div>
                <button type="submit" class="btn btn-primary">Đăng nhập</button>
                <p class="mt-3">
                    Chưa có tài khoản? <a href="index.php?action=dangky">Đăng ký ngay</a>
                </p>
            </form>
        </div>
    </div>
</div>

<?php include("inc/bottom.php"); ?>