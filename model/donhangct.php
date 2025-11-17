<?php
class DONHANGCT{
	
	// Thêm chi tiết đơn hàng mới, trả về khóa của dòng mới thêm
	public function laychitietdonhang($donhang_id){
        $db = DATABASE::connect();
        try{
            // Truy vấn lấy chi tiết đơn hàng (giá, số lượng) và tên mặt hàng
            $sql = "SELECT 
                        ct.*, 
                        mh.tenmathang, 
                        mh.hinhanh 
                    FROM 
                        donhangct ct
                    JOIN 
                        mathang mh ON ct.mathang_id = mh.id
                    WHERE 
                        ct.donhang_id = :donhang_id";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':donhang_id', $donhang_id);
            $cmd->execute();
            $ds_chitiet = $cmd->fetchAll();
            return $ds_chitiet;
        }
        catch(PDOException $e){
            $error_message=$e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            return []; // Trả về mảng rỗng nếu lỗi
        }
    }
	public function themchitietdonhang($donhang_id, $mathang_id, $dongia, $soluong, $thanhtien){
        $db = DATABASE::connect();
        try{
            $sql = "INSERT INTO donhangct (donhang_id, mathang_id, dongia, soluong, thanhtien)
                    VALUES (:donhang_id, :mathang_id, :dongia, :soluong, :thanhtien)";
            $cmd = $db->prepare($sql);
            $cmd->bindValue(':donhang_id', $donhang_id);
            $cmd->bindValue(':mathang_id', $mathang_id);
            $cmd->bindValue(':dongia', $dongia);
            $cmd->bindValue(':soluong', $soluong);
            $cmd->bindValue(':thanhtien', $thanhtien);
            return $cmd->execute();
        }
        catch(PDOException $e){
            $error_message=$e->getMessage();
            echo "<p>Lỗi truy vấn khi thêm chi tiết đơn hàng: $error_message</p>";
            return false;
        }
    }
	public function laychitietmathangtrongdon($donhang_id){
		$db = DATABASE::connect();
		try{
			// JOIN với bảng mathang để lấy tên mặt hàng và hình ảnh
			$sql = "SELECT ct.*, mh.tenmathang, mh.hinhanh
					FROM donhangct ct 
					JOIN mathang mh ON ct.mathang_id = mh.id
					WHERE ct.donhang_id = :donhang_id";
			$cmd = $db->prepare($sql);
			$cmd->bindValue(":donhang_id", $donhang_id);
			$cmd->execute();
			$ds_ct = $cmd->fetchAll();
			return $ds_ct;
		}
		catch(PDOException $e){
			$error_message=$e->getMessage();
			echo "<p>Lỗi truy vấn chi tiết đơn hàng: $error_message</p>";
			exit();
		}
	}

}
?>
