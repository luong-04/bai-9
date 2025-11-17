<?php include("../inc/top.php"); ?>
<div>
  <h3>Quản lý Khách hàng</h3>
  
  <?php
  if(isset($tb)){
  ?>
  <div class="alert alert-info alert-dismissible fade in">
      <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
      <strong>Thông báo!</strong> <?php echo $tb; ?>
  </div>
  <?php
  }
  ?>
  
  
  <h4><a class="btn btn-primary" data-toggle="modal" data-bs-toggle="collapse" data-bs-target="#demo">➕ Thêm khách hàng mới</a><h4>

<div id="demo" class="collapse">
	 
	
	<div class="modal-dialog">    
      <div class="modal-content">
        <div class="modal-header">
         
          <h4 class="modal-title">Thêm Khách hàng</h4>
        </div>
        <div class="modal-body">
          <form method="post">
            <div class="form-group">        
            <input class="form-control" type="email" name="txtemail" placeholder="Email" required>
            </div>
            <div class="form-group"><input class="form-control"  type="text" name="txtmatkhau" placeholder="Mật khẩu" required></div>
            <div class="form-group">        
            <input class="form-control" type="number" name="txtdienthoai" placeholder="Số điện thoại" required>
            </div>
            <div class="form-group">
            <input class="form-control"  type="text" name="txthoten" placeholder="Họ tên" required></div>
            
            <div class="form-group">
            <input type="hidden" name="action" value="them" >
            <input class="btn btn-primary"  type="submit" value="Thêm Khách hàng">
            <input class="btn btn-warning"  type="reset" value="Hủy"></div>
          </form>          
        </div>
        
      </div>
      
    </div>

</div>




 

  <br>

  <table class="table table-hover">
        <tr>
		<th><a href="index.php?sort=email">Email</a></th>
		<th><a href="index.php?sort=sodienthoai">Số điện thoại</a></th>
		<th><a href="index.php?sort=hoten">Họ tên</a></th>
		<th>Trạng thái</th>
		<th>Thao tác</th></tr>
      <?php foreach ($khachhang as $kh): ?>
        <tr><td><?php echo $kh["email"]; ?></td>
        	<td><?php echo $kh["sodienthoai"]; ?></td>
			<td><?php echo $kh["hoten"]; ?></td>
          <td><?php if($kh["trangthai"]==1) echo "Kích hoạt"; else echo "Khóa" ; ?></td>
          <td>
            <a href="index.php?action=xemchitiet&mand=<?php echo $kh["id"]; ?>">Cập nhật</a> |
            <?php 
            if($kh["trangthai"]==1){ ?>
              <a href="index.php?action=khoa&trangthai=0&mand=<?php echo $kh["id"]; ?>">Khóa</a> |
            <?php 
            }
            else { ?>
              <a href="index.php?action=khoa&trangthai=1&mand=<?php echo $kh["id"]; ?>">Kích hoạt</a> |
            <?php 
            }
            ?>
            <a href="index.php?action=xoa&mand=<?php echo $kh["id"]; ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa khách hàng <?php echo $kh["hoten"]; ?>?');">Xóa</a>
          </td></tr>
      <?php endforeach; ?>
  </table>
</div>
<?php include("../inc/bottom.php"); ?>