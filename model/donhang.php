<?php
class DONHANG{
	
	// Thêm đơn hàng mới, trả về khóa của dòng mới thêm
	public function themdonhang($nguoidung_id,$diachi_id,$tongtien){
		$db = DATABASE::connect();
		try{
			$sql = "INSERT INTO donhang(nguoidung_id, diachi_id, ngay, tongtien, tinhtrang) 
					VALUES(:nguoidung_id, :diachi_id, NOW(), :tongtien, 1)"; 
			$cmd = $db->prepare($sql);
			$cmd->bindValue(':nguoidung_id',$nguoidung_id);			
			$cmd->bindValue(':diachi_id',$diachi_id);
			$cmd->bindValue(':tongtien',$tongtien);
			$cmd->execute();
			$id = $db->lastInsertId();
			return $id;
		}
		catch(PDOException $e){
			$error_message=$e->getMessage();
			echo "<p>Lỗi truy vấn: $error_message</p>";
			exit();
		}
	}
    
    // Đọc tất cả đơn hàng (Dùng cho Admin)
    public function laytatcadonhang(){
        $db = DATABASE::connect();
        try{
            // ĐÃ SỬA: JOIN với bảng nguoidung (nd) thay vì khachhang (kh)
            $sql = "SELECT dh.*, nd.hoten AS tenkhachhang 
                    FROM donhang dh 
                    LEFT JOIN nguoidung nd ON dh.nguoidung_id = nd.id
                    ORDER BY dh.ngay DESC";
            $cmd = $db->prepare($sql);
            $cmd->execute();
            $ds_donhang = $cmd->fetchAll();
            return $ds_donhang;
        }
        catch(PDOException $e){
            $error_message=$e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }
    
    // ĐỌC: Lấy thông tin chi tiết một đơn hàng cụ thể
    public function laychitietdonhang($donhang_id){
        $db = DATABASE::connect();
        try{
            $sql = "SELECT 
                        dh.*, 
                        -- ĐÃ SỬA: Lấy thông tin từ nguoidung (nd)
                        nd.hoten AS tenkhachhang, nd.email AS emailkhachhang, nd.sodienthoai,
                        dc.diachi AS diachigiaohang, dc.macdinh, dc.sdt AS sdtgiaohang
                    FROM 
                        donhang dh 
                    LEFT JOIN 
                        nguoidung nd ON dh.nguoidung_id = nd.id -- ĐÃ SỬA: JOIN với bảng nguoidung
                    LEFT JOIN 
                        diachi dc ON dh.diachi_id = dc.id
                    WHERE 
                        dh.id = :donhang_id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':donhang_id', $donhang_id);
            $cmd->execute();
            $donhang = $cmd->fetch();
            return $donhang;
        }
        catch(PDOException $e){
            $error_message=$e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }
	
	// Đọc ds đơn hàng của 1 khách hàng
	public function laydonhangtheokhachhang($khachhang_id){
		$db = DATABASE::connect();
		try{
			$sql = "SELECT * FROM donhang WHERE nguoidung_id = :khachhang_id ORDER BY ngay DESC";
			$cmd = $db->prepare($sql);
			$cmd->bindValue(':khachhang_id', $khachhang_id);
			$cmd->execute();
			$ds_donhang = $cmd->fetchAll();
			return $ds_donhang;
		}
		catch(PDOException $e){
			$error_message=$e->getMessage();
			echo "<p>Lỗi truy vấn: $error_message</p>";
			exit();
		}
	}

    // Cập nhật trạng thái đơn hàng (Dùng cho Admin)
	public function capnhatTrangThai($donhang_id, $trangthai_moi){
		$db = DATABASE::connect();
		try{
			$sql = "UPDATE donhang SET tinhtrang = :tinhtrang_moi WHERE id = :donhang_id";
			$cmd = $db->prepare($sql);
			$cmd->bindValue(':tinhtrang_moi', $trangthai_moi);
			$cmd->bindValue(':donhang_id', $donhang_id);
			$cmd->execute();

            // Kiểm tra số dòng bị ảnh hưởng để xác định cập nhật thành công
			if ($cmd->rowCount() > 0) {
			    return true; 
			} else {
                // Trả về false nếu không có dòng nào được cập nhật (ID không tồn tại hoặc trạng thái không thay đổi)
			    return false;
			}
		}
		catch(PDOException $e){
            $error_message=$e->getMessage();
            echo "<p>LỖI TRUY VẤN: $error_message</p>";
            // Bỏ exit() để luồng code chính (Controller) có thể chuyển hướng.
            return false;
		}
	}
    
    // Cập nhật trạng thái hủy đơn hàng và kiểm tra chủ sở hữu (Dùng cho Khách hàng)
	public function huyDonHang($donhang_id, $khachhang_id){
		$db = DATABASE::connect();
		try{
            // Kiểm tra chỉ cho phép hủy nếu trạng thái là 1 (Đã đăng ký)
			$sql = "UPDATE donhang SET tinhtrang = 2 
                    WHERE id = :donhang_id 
                    AND nguoidung_id = :khachhang_id
                    AND tinhtrang = 1"; 
			$cmd = $db->prepare($sql);
			$cmd->bindValue(':donhang_id', $donhang_id);
			$cmd->bindValue(':khachhang_id', $khachhang_id);
			$cmd->execute();
            // Nếu có ít nhất 1 dòng bị ảnh hưởng (cập nhật thành công)
			return $cmd->rowCount() > 0; 
		}
		catch(PDOException $e){
			$error_message=$e->getMessage();
			echo "<p>Lỗi truy vấn: $error_message</p>";
			exit();
		}
	}
}
?>