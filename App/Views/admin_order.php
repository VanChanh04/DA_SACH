<div class="order-table">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Mã đơn hàng</th>
                <th>Tên khách hàng</th>
                <th>Trạng thái</th>
                <th>Cập nhật trạng thái</th>
                <th>Chi tiết</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($orderList as $list): ?>
                <?php if($list['status'] != 'gio-hang'): ?>
                    <tr>
                        <td></td>
                        <td><?=$list['order_code'] ?></td>
                        <td><?=$list['name'] ?></td>
                        <td>
                            <?php
                            switch ($list['status']) {
                                case 'cho-xac-nhan':
                                    echo '<div class="badge text-bg-warning">Chờ xác nhận</div>';
                                    break;
                                case 'cho-giao-hang':
                                    echo '<div class="badge text-bg-primary">Chờ giao hàng</div>';
                                    break;
                                case 'giao-hang-thanh-cong':
                                    echo '<div class="badge text-bg-success">Giao hàng thành công</div>';
                                    break;
                                case 'huy-don':
                                    echo '<div class="badge text-bg-danger">Hủy đơn</div>';
                                    break;
                                default:
                                    break;
                            }
                            ?>
                        </td>
                        <td>
                        <?php
                            switch ($list['status']) {
                                case 'cho-xac-nhan':
                                    echo '<a href="'.APPURL.'?url=order/updateStatusOrder/'.$list['order_code'].'" class="btn btn-success btn-sm">Đang giao hàng</a>';
                                    break;
                                case 'cho-giao-hang':
                                    echo '<a href="'.APPURL.'?url=order/updateStatusOrder/'.$list['order_code'].'" class="btn btn-success btn-sm">Giao hàng thành công</a>';
                                    break;
                                case 'giao-hang-thanh-cong':
                                    echo '<div class="badge text-bg-warning">đơn hàng đã hoàn thành</div>';
                                    break;
                                default:
                                    break;
                            }
                            ?>
                        </td>
                        <td><a href="<?= APPURL ?>?url=order/orderDetail/<?=$list['order_code']?>" class="btn btn-warning btn-sm">Chi tiết</a></td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal Cập nhật trạng thái -->
<div class="modal fade" id="updateStatusModal" tabindex="-1" role="dialog" aria-labelledby="updateStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateStatusModalLabel">Cập nhật trạng thái đơn hàng</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Đóng">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="update_status.php" method="POST" id="updateStatusForm">
                    <input type="hidden" name="order_code" id="order_code">
                    <div class="form-group">
                        <label for="status">Chọn trạng thái mới:</label>
                        <select class="form-control" id="status" name="status">
                            <option value="cho-xac-nhan">Chờ xác nhận</option>
                            <option value="cho-gia-hang">Chờ giao hàng</option>
                            <option value="giao-hang-thanh-cong">Giao hàng thành công</option>
                            <option value="huy-don">Hủy đơn</option>
                        </select>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                <button type="submit" class="btn btn-primary">Cập nhật</button>
            </div>
            </form>
        </div>
    </div>
</div>
