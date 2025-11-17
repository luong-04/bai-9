<?php
class KHACHHANG{
	
	// ĐÃ XÓA HÀM themkhachhang
	
	public function kiemtrakhachhanghople($email,$matkhau){
		$db = DATABASE::connect();
		try{
			// Kiểm tra trong bảng nguoidung với loại=3 (khách hàng)
			$sql = "SELECT * FROM nguoidung WHERE email=:email AND matkhau=:matkhau AND trangthai=1 AND loai=3";
			$cmd = $db->prepare($sql);
			$cmd->bindValue(":email", $email);
			$cmd->bindValue(":matkhau", md5($matkhau));
			$cmd->execute();
			$valid = ($cmd->rowCount () == 1);
			$cmd->closeCursor ();
			return $valid;			
		}
		catch(PDOException $e){
			$error_message=$e->getMessage();
			echo "<p>Lỗi truy vấn: $error_message</p>";
			exit();
		}
	}
	
	// lấy thông tin người dùng có $email
	public function laythongtinkhachhang($email){
		$db = DATABASE::connect();
		try{
			// Lấy thông tin từ bảng nguoidung với loại=3 (khách hàng)
			$sql = "SELECT * FROM nguoidung WHERE email=:email AND loai=3";
			$cmd = $db->prepare($sql);
			$cmd->bindValue(":email", $email);
			$cmd->execute();
			$ketqua = $cmd->fetch();
			$cmd->closeCursor();
			return $ketqua;
		}
		catch(PDOException $e){
			$error_message=$e->getMessage();
			echo "<p>Lỗi truy vấn: $error_message</p>";
			exit();
		}
	}

	public function laydanhsachkhachhang(){
        $db = DATABASE::connect();
        try{
            // SỬA: Truy vấn bảng nguoidung và lọc ra khách hàng (loai=3)
            $sql = "SELECT * FROM nguoidung WHERE loai=3 ORDER BY id DESC"; 
            $cmd = $db->prepare($sql);
            $cmd->execute();
            $ds = $cmd->fetchAll();
            return $ds;
        }
        catch(PDOException $e){
            $error_message=$e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }
	
	public function kiemtratrungemail($email){
		$db = DATABASE::connect();
		try{
			// Kiểm tra email trong bảng nguoidung (dùng chung cho mọi loại người dùng)
			$sql = "SELECT COUNT(*) FROM nguoidung WHERE email=:email";
			$cmd = $db->prepare($sql);
			$cmd->bindValue(":email", $email);
			$cmd->execute();
			$count = $cmd->fetchColumn(); 
			$cmd->closeCursor();
			return $count > 0;
		}
		catch(PDOException $e){
			$error_message=$e->getMessage();
			echo "<p>Lỗi truy vấn: $error_message</p>";
			exit();
		}
	}
	
	public function dangkykhachhang($email, $matkhau, $sodt, $hoten){
		$db = DATABASE::connect();
		try{
			// Chèn vào bảng nguoidung với loai=3 (khách hàng) và trangthai=1 (kích hoạt)
			$sql = "INSERT INTO nguoidung(email, matkhau, sodienthoai, hoten, loai, trangthai) 
					VALUES(:email, :matkhau, :sodt, :hoten, 3, 1)";
			$cmd = $db->prepare($sql);
			$cmd->bindValue(':email', $email);
			$cmd->bindValue(':matkhau', md5($matkhau));
			$cmd->bindValue(':sodt', $sodt);
			$cmd->bindValue(':hoten', $hoten);           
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
	
	public function capnhathoso($id, $hoten, $sodt, $matkhau_moi = null){
		$db = DATABASE::connect();
		try{
			$sql = "UPDATE nguoidung SET hoten = :hoten, sodienthoai = :sodt";
			
			if($matkhau_moi !== null && $matkhau_moi !== ''){
				$sql .= ", matkhau = :matkhau";
			}
			
			$sql .= " WHERE id = :id AND loai = 3"; 
			
			$cmd = $db->prepare($sql);
			
			$cmd->bindValue(':hoten', $hoten);
			$cmd->bindValue(':sodt', $sodt);
			$cmd->bindValue(':id', $id);
			
			if($matkhau_moi !== null && $matkhau_moi !== ''){
				$cmd->bindValue(':matkhau', md5($matkhau_moi));
			}
			
			$cmd->execute();
			
			// SỬA: Thay vì kiểm tra rowCount() > 0, ta chỉ kiểm tra việc thực thi có lỗi không.
			// Nếu thực thi không lỗi, coi như thành công (kể cả khi rowCount() = 0)
			return true; 
		}
		catch(PDOException $e){
			$error_message=$e->getMessage();
			echo "<p>Lỗi truy vấn khi cập nhật hồ sơ: $error_message</p>";
			return false; 
		}
	}
}
?>