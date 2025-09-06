<div class="container">
    <!-- <h1>Theo Dõi Đơn Hàng</h1>
    <div class="input-group">
      <label for="orderNumber">Nhập Mã Đơn Hàng:</label>
      <input type="text" id="orderNumber" placeholder="VD: 1234567890">
    </div>
    <button class="button">Kiểm Tra Đơn Hàng</button> -->

    <!-- Kết quả theo dõi đơn hàng (giả lập) -->
    <!-- <div class="result">
      <p><strong>Tình trạng đơn hàng:</strong> Đang vận chuyển</p>
      <p><strong>Dự kiến giao hàng:</strong> 27/02/2025</p>
      <p><strong>Vị trí hiện tại:</strong> Hồ Chí Minh</p>
    </div> -->
    <div class="user-table">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Ngày mua</th>
                            <th>Số sản phẩm</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($orderList as $list): ?>
                        <tr>
                            <td><?=$list['order_code']?></td>
                            <td><?=$list['date']?></td>
                            <td><?=$list['quantity']?></td>
                            <td><?=number_format($list['total'])?> đ</td>
                            <td>
                                <?php
                                switch ($list['status']) {
                                    case 'cho-xac-nhan':
                                        echo '<div class="badge text-bg-warning">Chờ xác nhận</div>';
                                        break;
                                    case 'cho-gia-hang':
                                        echo '<div class="badge text-bg-primary">Chờ xác nhận</div>';
                                        break;
                                    case 'giao-hang-thanh-cong':
                                        echo '<div class="badge text-bg-success">Giao hàng thành công</div>';
                                        break;
                                    case 'huy-don':
                                        echo '<div class="badge text-bg-danger">Hủy đơn</div>';
                                        break;
                                    
                                    default:
                                        # code...
                                        break;
                                }
                                ?>
                                </td>
                            <td>
                                <?php if($list['status'] == 'cho-xac-nhan'): ?>
                                <a href="<?=APPURL?>?url=order/cancelOrder/<?=$list['order_code']?>" class="btn btn-warning btn-sm">Hủy đơn</a>
                                <?php endif; ?>
                                <?php if(!$list['status']== 'huy-don'): ?>
                                <button class="btn btn-warning btn-sm">Trả hàng</button>
                                <?php elseif($list['status']== 'giao-hang-thanh-cong'): ?>
                                    <button class="btn btn-primary btn-sm">Đơn hàng đã hoàn thành</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>

                        <!-- Các người dùng khác sẽ được thêm vào đây -->
                    </tbody>
                </table>
            </div>
  </div>
