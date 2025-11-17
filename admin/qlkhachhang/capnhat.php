<?php include("../inc/top.php"); ?>
<div>
  <h3>3. Cập nhật thông tin khách hàng</h3>
  
  <p><a href="index.php">Quay lại Danh sách Khách hàng</a></p>
  
  <div class="modal-dialog">    
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Cập nhật Khách hàng: <?php echo $khachhang_ht["hoten"]; ?></h4>
        </div>
        <div class="modal-body">
          <form method="post" action="index.php">
            <input type="hidden" name="action" value="xulycapnhat">
            <input type="hidden" name="txtid" value="<?php echo $khachhang_ht["id"]; ?>">
            
            <div class="form-group">
            <label>Email</label>        
            <input class="form-control" type="email" name="txtemail" value="<?php echo $khachhang_ht["email"]; ?>" placeholder="Email" required>
            </div>
            
            <div class="form-group">
            <label>Mật khẩu (Để trống nếu không đổi)</label>
            <input class="form-control"  type="text" name="txtmatkhau" placeholder="Mật khẩu mới (Không bắt buộc)"></div>
            
            <div class="form-group">
            <label>Số điện thoại</label>        
            <input class="form-control" type="number" name="txtdienthoai" value="<?php echo $khachhang_ht["sodienthoai"]; ?>" placeholder="Số điện thoại" required>
            </div>
            
            <div class="form-group">
            <label>Họ tên</label>
            <input class="form-control"  type="text" name="txthoten" value="<?php echo $khachhang_ht["hoten"]; ?>" placeholder="Họ tên" required></div>
            
            <div class="form-group">
            <label>Trạng thái</label>
            <select class="form-control" name="opttrangthai">
                <option value="1" <?php if($khachhang_ht["trangthai"]==1) echo "selected"; ?>>Kích hoạt</option>
                <option value="0" <?php if($khachhang_ht["trangthai"]==0) echo "selected"; ?>>Khóa</option>
            </select></div>
            
            <div class="form-group">
            <input class="btn btn-success"  type="submit" value="Cập nhật">
            </div>
          </form>          
        </div>
        
      </div>
      
    </div>
</div>
<?php include("../inc/bottom.php"); ?>