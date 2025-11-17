<?php
session_start();
// Chặn truy cập nếu không phải admin (loai=1)
if(!isset($_SESSION["nguoidung"]) || $_SESSION["nguoidung"]["loai"] != 1)
    header("location:../index.php");

// 1. Kích hoạt và tải các model cần thiết
require_once("../../model/database.php");
require_once("../../model/donhang.php");
require_once("../../model/donhangct.php"); // Cần model chi tiết đơn hàng

$dh = new DONHANG();
$ct = new DONHANGCT(); // Đối tượng chi tiết đơn hàng

// Lấy action (hành động) từ request, mặc định là "donhang"
$action = $_REQUEST["action"] ?? "donhang";

// Định nghĩa các trạng thái đơn hàng để dùng chung (trạng thái 1-4)
$TRANG_THAI_DON_HANG = [
    1 => 'Đã đăng ký',
    2 => 'Đã hủy đơn hàng',
    3 => 'Đang giao hàng',
    4 => 'Đã thanh toán'
];

switch($action){
    // Xem danh sách tất cả đơn hàng
    case "donhang":
        $ds_donhang = $dh->laytatcadonhang(); 
        include("order_list.php"); 
        break;
        
    // Xử lý cập nhật trạng thái đơn hàng
    case "capnhat": 
        if(isset($_POST["iddh"]) && isset($_POST["tinhtrang_moi"])) {
            $donhang_id = $_POST["iddh"];
            $trangthai_moi = $_POST["tinhtrang_moi"];

            $capnhat_thanhcong = $dh->capnhatTrangThai($donhang_id, $trangthai_moi);

            if (!$capnhat_thanhcong) {
                // Nếu Model trả về false, dừng lại. Thông báo lỗi SQL sẽ được in ra từ Model.
                die("CẬP NHẬT KHÔNG THÀNH CÔNG: Kiểm tra thông báo lỗi SQL từ Model.");
            }
        }
        
        // Luôn chuyển hướng người dùng về trang danh sách
        header("Location: index.php?action=donhang");
        exit(); 
        
    // Xử lý chức năng IN ĐƠN HÀNG
    case "in":
        if(isset($_REQUEST["iddh"])){
            $donhang_id = $_REQUEST["iddh"];
            
            // 1. Lấy thông tin chi tiết đơn hàng (đơn hàng, khách hàng, địa chỉ)
            $donhang = $dh->laychitietdonhang($donhang_id); 
            
            // 2. Lấy danh sách mặt hàng chi tiết của đơn hàng đó
            $ds_chitiet = $ct->laychitietdonhang($donhang_id); 
            
            // Nếu không tìm thấy đơn hàng, chuyển hướng
            if (!$donhang) {
                header("Location: index.php?action=donhang&error=notfound");
                exit();
            }
            
            include("order_print.php"); 
        } else {
            // Nếu không có ID, quay lại trang danh sách
            header("Location: index.php?action=donhang");
        }
        break;
    
    default:
        $ds_donhang = $dh->laytatcadonhang(); 
        include("order_list.php"); 
        break;
}
?>