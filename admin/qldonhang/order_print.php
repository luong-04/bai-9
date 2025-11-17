<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hóa đơn Đơn hàng #<?php echo $donhang['id']; ?></title>
    <link href="../../inc/css/app.css" rel="stylesheet"> 
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .invoice-box {
            max-width: 800px; margin: auto; border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, .15); font-size: 12px;
            line-height: 18px; color: #555; padding: 20px;
        }
        /* Tối ưu hóa cho in ấn */
        @media print {
            .no-print { display: none !important; }
            .invoice-box { box-shadow: none; border: 0; }
        }
    </style>
</head>
<body>

<div class="invoice-box">
    <h3 class="text-center text-info">PHIẾU XÁC NHẬN ĐƠN HÀNG</h3>
    <p class="text-center">ABC Shop - Ngày: <?php echo date("d/m/Y H:i"); ?></p>
    <hr>

    <table>
        <tr>
            <td style="width: 50%;">
                <strong>Thông tin Khách hàng:</strong><br>
                Tên: <?php echo $donhang['tenkhachhang'] ?? 'Khách vãng lai'; ?><br>
                Email: <?php echo $donhang['emailkhachhang'] ?? 'N/A'; ?><br>
                SĐT: <?php echo $donhang['sodienthoai'] ?? 'N/A'; ?>
            </td>
            <td>
                <strong>Thông tin Đơn hàng:</strong><br>
                Mã ĐH: #<?php echo $donhang['id']; ?><br>
                Ngày đặt: <?php echo date("d/m/Y H:i:s", strtotime($donhang['ngay'])); ?><br>
                Tình trạng: <?php echo $TRANG_THAI_DON_HANG[$donhang['tinhtrang']] ?? 'Lỗi'; ?>
            </td>
        </tr>
        <tr>
            <td colspan="2"><br>
                <strong>Địa chỉ Giao hàng:</strong> <?php echo $donhang['diachigiaohang'] ?? 'Không có'; ?>
                (SĐT: <?php echo $donhang['sdtgiaohang'] ?? 'N/A'; ?>)
            </td>
        </tr>
    </table>
    
    <br>
    
    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 45%;">Tên sản phẩm</th>
                <th>Đơn giá</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php $stt = 1; foreach($ds_chitiet as $ct): ?>
            <tr>
                <td><?php echo $stt++; ?></td>
                <td><?php echo $ct['tenmathang']; ?></td>
                <td><?php echo number_format($ct['dongia']); ?>đ</td>
                <td><?php echo $ct['soluong']; ?></td>
                <td><?php echo number_format($ct['thanhtien']); ?>đ</td>
            </tr>
            <?php endforeach; ?>
            
            <tr>
                <td colspan="4" class="text-end"><strong>Tổng cộng:</strong></td>
                <td><strong><?php echo number_format($donhang['tongtien']); ?>đ</strong></td>
            </tr>
        </tbody>
    </table>
    
    <div class="row mt-4">
        <div class="col-6 text-center">
            <p><strong>Khách hàng</strong></p>
            <p>(Ký tên)</p>
        </div>
        <div class="col-6 text-center">
            <p><strong>Người lập phiếu</strong></p>
            <p>(Ký tên)</p>
        </div>
    </div>
    
    <div class="text-center mt-4 no-print">
        <button onclick="window.print()" class="btn btn-success">In hóa đơn (Ctrl + P)</button>
        <a href="index.php?action=donhang" class="btn btn-secondary">Quay lại</a>
    </div>
</div>

</body>
</html>