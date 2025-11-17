<?php 
session_start();
require("../model/database.php");
require("../model/danhmuc.php");
require("../model/mathang.php");
require("../model/giohang.php");
require("../model/khachhang.php");
require("../model/diachi.php");
require("../model/donhang.php");
require("../model/donhangct.php");

$dm = new DANHMUC();
$danhmuc = $dm->laydanhmuc();
$mh = new MATHANG();
$mathangxemnhieu = $mh->laymathangxemnhieu();
$khachhang = new KHACHHANG();
if(isset($_REQUEST["action"])){
    $action = $_REQUEST["action"];
}
else{
    $action="null"; 
}


switch($action){
    case "null": 	
    	$mathang = $mh->laymathang();	
        include("main.php");
        break;
    case "group": 
        if(isset($_REQUEST["id"])){
            $madm = $_REQUEST["id"];
            $dmuc = $dm->laydanhmuctheoid($madm);
            $tendm =  $dmuc["tendanhmuc"];   
            $mathang = $mh->laymathangtheodanhmuc($madm);
            include("group.php");
        }
        else{
            include("main.php");
        }
        break;
    case "detail": 
        if(isset($_GET["id"])){
            $mahang = $_GET["id"];
            // tăng lượt xem lên 1
            $mh->tangluotxem($mahang);
            // lấy thông tin chi tiết mặt hàng
            $mhct = $mh->laymathangtheoid($mahang);
            // lấy các mặt hàng cùng danh mục
            $madm = $mhct["danhmuc_id"];
            $mathang = $mh->laymathangtheodanhmuc($madm);
            include("detail.php");
        }
        break;
    case "chovaogio":    
        if(isset($_REQUEST["id"]))
            $id = $_REQUEST["id"];
        if(isset($_REQUEST["soluong"]))
            $soluong = $_REQUEST["soluong"];
        else
            $soluong = 1;

        if(isset($_SESSION['giohang'][$id])){ // nếu đã có trong giỏ thi tăng số lượng
            $soluong += $_SESSION['giohang'][$id];
            $_SESSION['giohang'][$id] = $soluong;
        }
        else{       // nếu chưa thì thêm vào giỏ
            themhangvaogio($id, $soluong);
        }

        //themhangvaogio($_REQUEST["id"], $soluong);

        $giohang = laygiohang();   
        include("cart.php");
        break;
    case "giohang":  
        $giohang = laygiohang();   
        include("cart.php");
        break;
    case "capnhatgio":
        if(isset($_REQUEST["mh"])){
            $mh = $_REQUEST["mh"];
            foreach ($mh as $id => $soluong) {
                if($soluong > 0)
                    capnhatsoluong($id, $soluong);
                else 
                    xoamotmathang($id);                
            }
        }  
        $giohang = laygiohang();   
        include("cart.php");
        break;
    case "xoagiohang":  
        xoagiohang();
        $giohang = laygiohang();   
        include("cart.php");
        break;
    case "thanhtoan":        
        $giohang = laygiohang();
        include("checkout.php");
        break;
	case "lichsumuahang":
        if(isset($_SESSION["khachhang"])){
            $khachhang_id = $_SESSION["khachhang"]["id"];
            
            $dh = new DONHANG();
            // Lấy danh sách đơn hàng của khách hàng này
            $ds_donhang = $dh->laydonhangtheokhachhang($khachhang_id);
            
            // Lấy danh sách trạng thái để hiển thị (từ Admin Controller)
            $TRANG_THAI_DON_HANG = [
                1 => 'Đã đăng ký',
                2 => 'Đã hủy đơn hàng',
                3 => 'Đang giao hàng',
                4 => 'Đã thanh toán'
            ];
            
            include("history.php"); // View lịch sử mua hàng
        } else {
            // Nếu chưa đăng nhập, yêu cầu đăng nhập
            header("Location: index.php?action=dangnhap");
        }
        break;
    case "luudonhang": 
        
        $diachi_input = $_POST["txtdiachi"] ?? '';
        $sodienthoai = $_POST["txtsodienthoai"] ?? ''; // Lấy SĐT từ form
        $diachi_id = null; 
        
        // 1. Xử lý thông tin khách hàng
        if(!isset($_SESSION["khachhang"])){
            $email = $_POST["txtemail"];
            $hoten = $_POST["txthoten"];
            // Sử dụng SĐT làm mật khẩu mặc định (hoặc password ngẫu nhiên)
            $matkhau_mac_dinh = $sodienthoai; 
            
            $kh = new KHACHHANG();
            
            // >>> ĐIỂM SỬA LỖI: DÙNG DANGKYKHACHHANG THAY CHO THEM KHACHHANG <<<
            // Hàm dangkykhachhang() nhận email, matkhau, sdt, hoten
            $khachhang_id = $kh->dangkykhachhang($email, $matkhau_mac_dinh, $sodienthoai, $hoten); 
            
			if ($khachhang_id <= 0) {
			    // Nếu việc tạo khách hàng thất bại (ví dụ: lỗi trùng email), dừng ngay
			    die("Lỗi: Không thể tạo Khách hàng mới. Vui lòng kiểm tra Model/DB hoặc Email đã tồn tại.");
			}	
		}
        else{
            $khachhang_id = $_SESSION["khachhang"]["id"];
            // Thêm kiểm tra, đảm bảo ID từ session là hợp lệ
            if ($khachhang_id <= 0) {
                die("Lỗi: ID khách hàng từ Session không hợp lệ.");
            }
        }
        
        // 2. Lưu địa chỉ giao hàng và lấy ID
        // Cần đảm bảo cột 'diachi' trong DB không bị NULL, nên ta kiểm tra $diachi_input
        if (!empty($diachi_input)) {
            $dc = new DIACHI();
            // Hàm themdiachi cần có SĐT giao hàng (giả định SĐT này là SĐT của khách hàng)
            // Giả định hàm: themdiachi($khachhang_id, $diachi_string, $sdt_giao);
            // SỬA: BẠN CẦN THÊM THAM SỐ SỐ ĐIỆN THOẠI VÀO HÀM THEMDIACCI TRONG MODEL
            $diachi_id = $dc->themdiachi($khachhang_id, $diachi_input, $sodienthoai); // Giả định hàm này nhận SĐT
            
            if ($diachi_id <= 0) {
                 die("Lỗi: Không thể lưu địa chỉ giao hàng. Kiểm tra lại Model DIACHI.");
            }
        } else {
            echo "Lỗi: Vui lòng nhập địa chỉ giao hàng.";
            break; 
        }


        // 3. Lưu đơn hàng
        // Chỉ lưu đơn hàng nếu $diachi_id đã có giá trị hợp lệ
        if ($diachi_id > 0) {
            $dh = new DONHANG();
            $tongtien = tinhtiengiohang();
            $donhang_id = $dh->themdonhang($khachhang_id,$diachi_id,$tongtien);
        
            // 4. Lưu chi tiết đơn hàng
            $ct = new DONHANGCT();      
            $giohang = laygiohang();
            foreach($giohang as $id => $mh){
                $dongia = $mh["giaban"];
                $soluong = $mh["soluong"];
                $thanhtien = $mh["thanhtien"];
                $ct->themchitietdonhang($donhang_id,$id,$dongia,$soluong,$thanhtien);
                $mh_model = new MATHANG(); // Đổi tên biến để tránh trùng lặp
                $mh_model->capnhatsoluong($id, $soluong);
            }
            
            // 5. Xóa giỏ hàng và chuyển trang
            xoagiohang();
            include("message.php");
        } else {
            
            echo "Lỗi hệ thống: Không thể lưu địa chỉ giao hàng.";
        }
        
        break;
	case "chitietdonhang": 
        if(isset($_GET["id"])){
            $donhang_id = $_GET["id"];
            
            // Khởi tạo Model nếu chưa tồn tại (để tránh lỗi)
            if (!isset($dh)) {
                $dh = new DONHANG();
            }

            // Lấy thông tin chi tiết đơn hàng (người dùng, địa chỉ)
            $donhang_ct = $dh->laychitietdonhang($donhang_id); 
            
            // Lấy chi tiết các mặt hàng trong đơn hàng đó (từ DONHANGCT Model)
            $ct = new DONHANGCT();
            $ds_mathang_ct = $ct->laychitietmathangtrongdon($donhang_id);

            // Kiểm tra và bảo mật: Đảm bảo khách hàng chỉ xem được đơn hàng của chính mình (Tùy chọn)
            if (!isset($_SESSION['khachhang']) || $donhang_ct['nguoidung_id'] != $_SESSION['khachhang']['id']) {
                $error_message = "Bạn không có quyền xem đơn hàng này.";
                include("history.php"); // Hoặc chuyển hướng đến trang lỗi
                exit();
            }
            
            // Định nghĩa trạng thái đơn hàng (Cần có để View hiển thị)
            $TRANG_THAI_DON_HANG = [
                1 => 'Đã đăng ký',
                2 => 'Đã hủy đơn hàng',
                3 => 'Đang giao hàng',
                4 => 'Đã thanh toán'
            ];

            include("order_detail.php"); // Nhúng View chi tiết đơn hàng
        } else {
            // Nếu thiếu ID, quay lại lịch sử mua hàng
            header("Location: index.php?action=lichsumuahang");
        }
        break;
    case "dangnhap":
        include("login.php"); // Hiển thị form đăng nhập
        break;
        
    case "xldangnhap":
        if(isset($_POST["txtemail"]) && isset($_POST["txtmatkhau"])){
            $email = $_POST["txtemail"];
            $matkhau = $_POST["txtmatkhau"];
            
            $kh = new KHACHHANG();
            if($kh->kiemtrakhachhanghople($email, $matkhau)){
                // Lấy thông tin chi tiết và lưu vào Session
                $_SESSION["khachhang"] = $kh->laythongtinkhachhang($email);
                
                // Chuyển hướng về trang chủ
                header("Location: index.php");
                exit();
            } else {
                // Đăng nhập thất bại, quay lại trang đăng nhập kèm thông báo
                $error_message = "Email hoặc mật khẩu không đúng.";
                include("login.php");
            }
        } else {
            header("Location: index.php?action=dangnhap");
        }
        break;
    case "thongtin":
        // đọc thông tin các đơn của khách
        include("info.php"); // trang info.php hiển thị các đơn đã đặt
        break;
	case 'hoso': 
        // 1. Kiểm tra xem khách hàng đã đăng nhập chưa
        if (!isset($_SESSION['khachhang'])) {
            header("Location: index.php?action=dangnhap"); // Chuyển hướng về trang đăng nhập nếu chưa
            exit();
        }
        
        // 2. Khởi tạo biến thông báo (để tránh lỗi undefined trong hosocanhan.php)
        $thongbao = ""; 
        
        // 3. Nhúng file View hiển thị form hồ sơ
        include("hosocanhan.php"); // Giả định file hosocanhan.php nằm trong thư mục 'view'
        break;

    // TRƯỜNG HỢP XỬ LÝ DỮ LIỆU FORM: Sau khi người dùng nhấn nút "Lưu Thay Đổi"
    case 'capnhathoso':
        if(!isset($_SESSION['khachhang'])){
            header("Location: index.php?action=dangnhap");
            exit();
        }
        
        // Lấy dữ liệu và gọi hàm cập nhật
        $id = $_SESSION['khachhang']['id'];
        $hoten = $_POST['hoten'] ?? '';
        $sodt = $_POST['sodt'] ?? '';
        
        // Thêm kiểm tra: nếu trường mật khẩu mới rỗng, gán null, nếu không, gán giá trị
        $matkhau_moi = empty($_POST['matkhau_moi']) ? null : $_POST['matkhau_moi'];
        
       if ($khachhang->capnhathoso($id, $hoten, $sodt, $matkhau_moi)) {
			
			// ⭐⭐⭐ BƯỚC SỬA LỖI QUAN TRỌNG: Cập nhật SESSION ⭐⭐⭐
			// 1. Lấy dữ liệu mới nhất từ CSDL bằng email đã lưu
			$email_hientai = $_SESSION['khachhang']['email'];
			$kh_moi = $khachhang->laythongtinkhachhang($email_hientai); 
			
			// 2. Ghi đè SESSION với dữ liệu mới
			$_SESSION['khachhang'] = $kh_moi; 

			$thongbao = "Cập nhật hồ sơ thành công! ✅ Dữ liệu mới đã được áp dụng.";
        } else {
            $thongbao = "Cập nhật hồ sơ thất bại do lỗi hệ thống (DB). ❌";
        }
        
        // Sau khi xử lý, hiển thị lại trang hồ sơ cá nhân với thông báo
        include("hosocanhan.php"); 
        break;
	case "dangky":
        // Hiển thị form đăng ký
        include("register.php"); 
        break;
        
    case "xldangky":
        if(isset($_POST["txtemail"]) && isset($_POST["txtmatkhau"]) && isset($_POST["txthoten"]) && isset($_POST["txtsodt"])){
            $email = trim($_POST["txtemail"]);
            $matkhau = $_POST["txtmatkhau"];
            $hoten = $_POST["txthoten"];
            $sodt = $_POST["txtsodt"];
            
            // Khởi tạo đối tượng khách hàng
            $kh = new KHACHHANG();
            
            // 1. Kiểm tra email đã tồn tại chưa
            if($kh->kiemtratrungemail($email)){
                $error_message = "Email này đã được sử dụng. Vui lòng chọn email khác.";
                include("register.php");
                exit();
            }
            
            // 2. Thực hiện đăng ký
            $new_user_id = $kh->dangkykhachhang($email, $matkhau, $sodt, $hoten);
            
            if($new_user_id > 0){
                // Đăng ký thành công, tự động đăng nhập và chuyển hướng về trang chủ
                $_SESSION["khachhang"] = $kh->laythongtinkhachhang($email);
                header("Location: index.php");
                exit();
            } else {
                $error_message = "Đăng ký không thành công. Vui lòng thử lại.";
                include("register.php");
                exit();
            }
        } else {
            // Dữ liệu không hợp lệ, quay lại form đăng ký
            header("Location: index.php?action=dangky");
            exit();
        }
        break;
    case "dangxuat":
        unset($_SESSION["khachhang"]);
        header("Location: index.php");
        break;
}
?>