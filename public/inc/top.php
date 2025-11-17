<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
        <title>Văn phòng phẩm AGU</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />

        <style>
            /* 1. CSS cho LI chứa menu người dùng */
            .user-menu-item { 
                list-style-type: none !important;
                margin-right: 10px; /* Khoảng cách với nút Giỏ hàng */
            }
            
            /* 2. CSS cho NÚT BẤM (Anchor Tag) chính */
            .user-menu-link {
                /* Màu nền xanh Blue nổi bật */
                background-color: #0088cc; 
                color: white !important; 
                padding: 8px 15px !important; 
                border-radius: 5px; 
                font-weight: 500; 
                border: 1px solid #0088cc;
            }

            /* Hiệu ứng di chuột cho nút bấm chính */
            .user-menu-link:hover,
            .user-menu-link:focus {
                background-color: #0077b3 !important; 
                border-color: #0077b3 !important;
                color: white !important; 
            }
            
            /* 3. CSS cho PHẦN THẢ XUỐNG (Dropdown Menu) */
            .user-menu-item .dropdown-menu {
                border-radius: 5px; 
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); 
                margin-top: 5px; 
                min-width: 180px; 
                /* Đặt menu sổ về phía bên phải nếu cần */
                right: 0;
                left: auto;
            }

            /* 4. Định dạng từng mục trong Dropdown */
            .user-menu-item .dropdown-item {
                font-size: 14px;
                padding: 8px 16px;
                color: #333; 
            }

            /* 5. Hiệu ứng rê chuột (Hover) cho mục Dropdown */
            .user-menu-item .dropdown-item:hover {
                background-color: #e6f7ff; /* Màu nền xanh nhạt khi hover */
                color: #0088cc; /* Màu chữ xanh khi hover */
            }
        </style>
    </head>
    <body id="top">
        
        <nav class="navbar navbar-expand-lg navbar-dark bg-info shadow">
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand" href="index.php"><i class="bi bi-shop-window"></i> ABC Shop</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href="index.php">Trang chính</a></li>
                        <li class="nav-item"><a class="nav-link" href="#!">Giới thiệu</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Danh mục sản phẩm</a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">                                
                                <?php foreach ($danhmuc as $d): ?>
                                    <li><a class="dropdown-item" href="?action=group&id=<?php echo $d["id"]; ?>">
                                        <?php echo $d["tendanhmuc"]; ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    </ul>
                    <div class="d-flex align-items-center"> <?php if (isset($_SESSION["khachhang"])): ?>
                            <li class="nav-item dropdown user-menu-item"> 
								<a class="nav-link dropdown-toggle user-menu-link" href="#" id="navbarDropdownUser" role="button" data-bs-toggle="dropdown" aria-expanded="false">
									<i class="bi bi-person-circle me-1"></i> Chào, <?php echo $_SESSION["khachhang"]["hoten"]; ?>
								</a>
								<ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownUser"> <li><a class="dropdown-item" href="index.php?action=lichsumuahang">Lịch sử mua hàng</a></li>
									<li><a class="dropdown-item" href="index.php?action=thongtin">Thông tin cá nhân</a></li>
									<li><hr class="dropdown-divider"></li>
									<li><a class="dropdown-item" href="index.php?action=dangxuat">Đăng xuất</a></li>
								</ul>
							</li>
						<?php else: ?>
							<li class="nav-item user-menu-item">
								<a href="index.php?action=dangnhap" class="btn btn-outline-light user-menu-link" >Đăng nhập</a>
							</li>
						<?php endif; ?>
                        
                        <a href="index.php?action=giohang" class="btn btn-outline-light" ><i class="bi bi-cart3"></i> Giỏ hàng <span class="badge bg-danger text-white ms-1 rounded-pill"><?php echo demsoluongtronggio(); ?></span></a>
                    </div>
                </div>
            </div>
        </nav>
        
        <section class="py-5">            
            <div class="container px-4 px-lg-5 mt-1">