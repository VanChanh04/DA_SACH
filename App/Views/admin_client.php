<?php if(isset($_GET['message'])): ?>
    <div class="alert alert-success">
        <?= $_GET['message'] ?>
    </div>
<?php endif; ?>

            <!-- Bảng quản lý người dùng -->
            <div class="user-table">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tên người dùng</th>
                            <th>Email</th>
                            <th>Vai trò</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($allUser as $user): ?>
                        <tr>
                            <td><?=$user['id']?></td>
                            <td><?=$user['name']?></td>
                            <td><?=$user['email']?></td>
                            <td><?=$user['rights']?></td>
                            <td><?=($user['status']== 'Locked') ?'Đã khóa':'Hoạt động'?></td>
                            <td>

                                <a href="<?=APPURL?>?url=user/detailUser/<?=$user['id']?>" class="btn btn-info btn-sm view-details <?= $user['status'] == 'Locked' ? 'disabled-link' : '' ?>">Xem chi tiết</a>

       

                                <a href="<?=APPURL?>?url=user/editUser/<?=$user['id']?>" class="btn btn-warning btn-sm">Sửa</a>
                                <?php if($user['status'] == 'Locked'): ?>
                                <a href="<?=APPURL?>?url=user/unlockUser/<?=$user['id']?>" class="btn btn-danger btn-sm">Mở Khóa</a>
                                <?php else: ?>
                                    <a href="<?=APPURL?>?url=user/lockedUser/<?=$user['id']?>" class="btn btn-danger btn-sm">Khóa</a>
                                <?php endif;?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <!-- Các người dùng khác sẽ được thêm vào đây -->
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <!-- Modal xem chi tiết người dùng -->
    <div class="modal fade" id="viewUserModal" tabindex="-1" aria-labelledby="viewUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewUserModalLabel">Chi tiết người dùng</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Nội dung chi tiết người dùng sẽ được hiển thị tại đây -->
                    <p><strong>Tên người dùng:</strong> Nguyễn Văn A</p>
                    <p><strong>Email:</strong> a.nguyen@example.com</p>
                    <p><strong>Vai trò:</strong> Quản trị viên</p>
                    <p><strong>Trạng thái:</strong> Hoạt động</p>
                    <p><strong>Ngày đăng ký:</strong> 01/01/2022</p>
                    <p><strong>Số điện thoại:</strong> 0123456789</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                    <button type="button" class="btn btn-primary">Cập nhật người dùng</button>
                </div>
            </div>
        </div>
    </div>