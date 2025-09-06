   <!-- Modal xem chi tiết người dùng -->
    <div class="" id="viewUserModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title mb-3" id="viewUserModalLabel">Chi tiết người dùng</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Nội dung chi tiết người dùng sẽ được hiển thị tại đây -->
                    <p><strong>Tên người dùng:</strong> <?=$userById['name']?></p>
                    <p><strong>Email:</strong> <?=$userById['email']?></p>
                    <p><strong>Vai trò:</strong> <?=$userById['rights']?></p>
                    <p><strong>Trạng thái:</strong> Hoạt động</p>
                    <p><strong>Ngày đăng ký:</strong> 01/01/2022</p>
                    <p><strong>Số điện thoại:</strong> <?=$userById['phone']?></p>
                </div>
                <div class="modal-footer">
                    
                    <a href="<?=APPURL?>?url=page/adminClient" class="btn btn-secondary">Đóng</a>
                    <a href="<?=APPURL?>?url=user/editUser/<?=$userById['id']?>" class="btn btn-primary">Cập nhật</a>
                </div>
            </div>
        </div>
    </div>