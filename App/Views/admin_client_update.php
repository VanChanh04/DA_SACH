

    <!-- Modal sửa sản phẩm -->
    <div class="" id="updateProductModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title mb-3" id="addProductModalLabel"><strong>Chỉnh sửa sản phẩm</strong></h5>
                    <!-- Thêm lớp ml-auto để đẩy nút Close sang cuối dòng -->
                    <button type="button" class="close ml-auto" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?=APPURL?>?url=user/updateUser" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="productName">Id người dùng</label>
                            <input type="text" class="form-control" id="productId" value="<?=$userById['id']?>" disabled>
                            
                        </div>
                        <div class="form-group">
                            <label for="productName">Tên người dùng</label>
                            <input type="text" class="form-control" id="productName" name="userName" value="<?=$userById['name']?>" placeholder="Nhập tên sản phẩm">
                        </div>
                        <div class="form-group">
                            <label for="productPrice">Số điện thoại</label>
                            <input type="number" class="form-control" id="productPrice" name="userPhone" value="<?=$userById['phone']?>" placeholder="Nhập giá sản phẩm">
                        </div>
                        <div class="form-group">
                            <label for="productQuantity">Địa chỉ</label>
                            <input type="number" class="form-control" id="productQuantity" name="userAddress" value="<?=$userById['address']?>" placeholder="Nhập số lượng sản phẩm">
                        </div>
                        <div class="form-group">
                            <label for="productDescription">email</label>
                            <input type="email" class="form-control" id="productQuantity" name="userEmail" value="<?=$userById['email']?>" placeholder="Nhâp email">
                        </div>
                        <div class="form-group">
                            <label for="productImage">Hình ảnh sản phẩm</label>
                            <input type="text" class="form-control" id="productImage" name="userPassword" value="<?=$userById['password']?>">
                            
                        </div>
                        <input type="hidden" class="form-control" id="productId" name="userId" value="<?=$userById['id']?>">
                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
