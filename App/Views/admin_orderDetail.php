<div class="container mt-5">
        <h2 class="text-center mb-4">Chi tiết Đơn hàng</h2>
        <div class="card">
            <div class="card-header">
                Mã đơn hàng: <?=$orderDetail['order_code']?>
            </div>
            <div class="card-body">
                <h5 class="card-title">Tên khách hàng: <?=$orderDetail['user_name']?></h5>
                <p class="card-text">Ngày đặt: <?=$orderDetail['date']?></p>
                <?php 
                switch ($orderDetail['status']) {
                    case 'cho-xac-nhan':
                        echo '<p class="card-text">Trạng thái: Chờ xác nhận</p>';
                        break;
                        case 'cho-giao-hang':
                            echo '<p class="card-text">Trạng thái: Chờ giao hàng</p>';
                            break;
                            case 'giao-hang-thanh-cong':
                                echo '<p class="card-text">Trạng thái: Giao hàng thành công</p>';
                                break;
                                case 'huy-don':
                                    echo '<p class="card-text">Trạng thái: Hủy đơn</p>';
                                    break;
                    
                    default:
                        # code...
                        break;
                }
                ?>
                
                <h6 class="mt-4">Danh sách sản phẩm:</h6>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tên sản phẩm</th>
                            <th>Số lượng</th>
                            <th>Giá</th>
                            <th>Tổng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $productNames = explode(", ", $orderDetail['product_names']);
                        $quantities = explode(", ", $orderDetail['quantities']);
                        $prices = explode(", ", $orderDetail['prices']);

                        
                        for($i = 0; $i < count($productNames); $i++): ?>
                        <tr>
                            <td><?=$i + 1?></td>
                            <td><?php echo $productNames[$i] ?></td>
                            <td><?php echo $quantities[$i] ?></td>
                            <td><?php echo number_format($prices[$i])?> đ</td>
                            <td><?php echo number_format($prices[$i] * $quantities[$i])?> đ</td>
                        </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
                <h5 class="mt-3">Tổng tiền: <?php echo number_format($orderDetail['total']) ?> đ</h5>
                <a href="<?= APPURL ?>?url=page/adminOrder" class="btn btn-success mt-3">Đóng</a>
            </div>
        </div>
    </div>