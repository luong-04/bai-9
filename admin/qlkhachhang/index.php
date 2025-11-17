<?php 
session_start();
// Yêu cầu tài khoản Quản trị viên (loai = 1) mới được phép dùng chức năng này
if(!isset($_SESSION["nguoidung"]) || $_SESSION["nguoidung"]["loai"] != 1)
    header("location:../index.php");

require("../../model/database.php"); 
require("../../model/nguoidung.php");
require("../../model/khachhang.php"); // 🌟 THÊM: Cần model Khách hàng

if(isset($_REQUEST["action"])){
    $action = $_REQUEST["action"];
}
else{
    $action="macdinh"; 
}

$nguoidung_db = new NGUOIDUNG();
$khachhang_db = new KHACHHANG(); // 🌟 SỬ DỤNG: Đối tượng KHACHHANG để quản lý Khách hàng


switch($action){
    case "macdinh":
        // 1. Xem danh sách khách hàng (từ bảng khachhang)
        $khachhang = $khachhang_db->laydanhsachkhachhang(); // 🌟 CHỈNH SỬA: Dùng $khachhang_db

        // Sắp xếp
		if(isset($_GET["sort"])){
			$sort = $_GET["sort"];
			switch($sort){
				case 'email':
					usort($khachhang, function($a, $b){ return strcmp($a["email"], $b["email"]); });
					break;
				case 'sodienthoai':
					usort($khachhang, function($a, $b){ return strcmp($b["sodienthoai"], $a["sodienthoai"]); });
					break;
				case 'hoten':
					usort($khachhang, function($a, $b){ return strcmp($b["hoten"], $a["hoten"]); });
					break;
				default:
					ksort($khachhang);
					break;
			}
		}
        $tieude = "Danh sách Khách hàng";
        include("main.php");
        break;

    case "them":
        // 2. Thêm khách hàng mới (vào bảng khachhang)
        $email = $_POST["txtemail"];
        $matkhau = $_POST["txtmatkhau"];
        $sodt = $_POST["txtdienthoai"];
        $hoten = $_POST["txthoten"];

        // Kiểm tra email tồn tại trong bảng NguoiDung (Admin/NV) HOẶC KhachHang
        if($nguoidung_db->laythongtinnguoidung($email) || $khachhang_db->laythongtinkhachhang_by_email($email)){ // 🌟 CHỈNH SỬA: Dùng $khachhang_db
            $tb = "Email này đã được cấp tài khoản!";
        }
        else{
            if(!$khachhang_db->themkhachhang($email,$matkhau,$sodt,$hoten)){ // 🌟 CHỈNH SỬA: Dùng $khachhang_db
                $tb = "Không thêm được khách hàng!";
            } else {
                $tb = "Đã thêm khách hàng thành công!";
            }
        }
        $khachhang = $khachhang_db->laydanhsachkhachhang(); // 🌟 CHỈNH SỬA: Dùng $khachhang_db
        $tieude = "Danh sách Khách hàng";
        include("main.php");        
        break;

    case "khoa":   
        // Khóa/Kích hoạt khách hàng (dùng doitrangthaikhachhang)
        $mand = $_GET["mand"];
        $trangthai = $_GET["trangthai"];
        if(!$khachhang_db->doitrangthaikhachhang($mand, $trangthai)){ // 🌟 CHỈNH SỬA: Dùng $khachhang_db
            $tb = "Lỗi đổi trạng thái!";
        } else {
            $tb = "Đã đổi trạng thái khách hàng!";
        }
        $khachhang = $khachhang_db->laydanhsachkhachhang(); // 🌟 CHỈNH SỬA: Dùng $khachhang_db
        $tieude = "Danh sách Khách hàng";
        include("main.php");
        break;

    case "xoa":
        // 4. Xóa khách hàng (dùng xoaKhachHang)
        $mand = $_GET["mand"];
        if(!$khachhang_db->xoaKhachHang($mand)){ // 🌟 CHỈNH SỬA: Dùng $khachhang_db
            $tb = "Lỗi: Không xóa được Khách hàng (có thể do ràng buộc khóa ngoại)."; 
        } else {
            $tb = "Đã xóa Khách hàng thành công.";
        }
        $khachhang = $khachhang_db->laydanhsachkhachhang(); // 🌟 CHỈNH SỬA: Dùng $khachhang_db
        $tieude = "Danh sách Khách hàng";
        include("main.php");
        break;
        
    case "xemchitiet":
        // Chuẩn bị dữ liệu cho form Cập nhật (Chức năng 3)
        $mand = $_GET["mand"];
        $khachhang_ht = $khachhang_db->laythongtinkhachhang_id($mand); // 🌟 CHỈNH SỬA: Dùng $khachhang_db
        
        if(!$khachhang_ht){ 
             $tb = "ID Khách hàng không hợp lệ.";
             $khachhang = $khachhang_db->laydanhsachkhachhang(); // 🌟 CHỈNH SỬA: Dùng $khachhang_db
             include("main.php");
        } else {
            $tieude = "Cập nhật Khách hàng";
            include("capnhat.php"); 
        }
        break;

    case "xulycapnhat":
        // 3. Xử lý POST Cập nhật thông tin khách hàng
        $id = $_POST["txtid"];
        $email = $_POST["txtemail"];
        $sodt = $_POST["txtdienthoai"];
        $hoten = $_POST["txthoten"];
        $matkhau_moi = $_POST["txtmatkhau"]; 
        $trangthai = $_POST["opttrangthai"];

        if($khachhang_db->capnhatthongtinkhachhang($id, $email, $sodt, $hoten, $matkhau_moi, $trangthai)){ // 🌟 CHỈNH SỬA: Dùng $khachhang_db
            $tb = "Cập nhật khách hàng thành công!";
        } else {
            $tb = "Lỗi: Cập nhật khách hàng thất bại.";
        }

        $khachhang = $khachhang_db->laydanhsachkhachhang(); // 🌟 CHỈNH SỬA: Dùng $khachhang_db
        $tieude = "Danh sách Khách hàng";
        include("main.php");
        break;

    default:
        break;
}
?>