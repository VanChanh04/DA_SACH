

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
                    <form action="<?=APPURL?>?url=product/updateProduct" method="POST" enctype="multipart/form-data">
                        <div class="form-group mb-3">
                            <label for="productName">Danh mục</label>
                            <select name="categoryId" id="">
                                <?php foreach($categories as $category): ?>
                                <option value="<?=$category['id']?>"><?=$category['name']?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="productName">Mã sản phẩm</label>
                            <input type="text" class="form-control" id="productId" value="<?=$product['id']?>" disabled>
                            
                        </div>
                        <div class="form-group">
                            <label for="productName">Tên sản phẩm</label>
                            <input type="text" class="form-control" id="productName" name="productName" value="<?=$product['name']?>" placeholder="Nhập tên sản phẩm">
                        </div>
                        <div class="form-group">
                            <label for="productPrice">Giá</label>
                            <input type="number" class="form-control" id="productPrice" name="productPrice" value="<?=$product['price']?>" placeholder="Nhập giá sản phẩm">
                        </div>
                        <div class="form-group">
                            <label for="productQuantity">Số lượng</label>
                            <input type="number" class="form-control" id="productQuantity" name="productQuantity" value="<?=$product['quantity']?>" placeholder="Nhập số lượng sản phẩm">
                        </div>
                        <div class="form-group">
                            <label for="productDescription">Mô tả sản phẩm</label>
                            <textarea class="form-control" id="productDescription" name="productDescription" rows="4" placeholder="Nhập mô tả về sản phẩm" required><?=$product['description']?></textarea>
                            <small id="productDescriptionHelp" class="form-text text-muted">Hãy mô tả sản phẩm chi tiết, bao gồm tính năng và công dụng.</small>
                        </div>
                        <div class="form-group">
                            <label for="productImage">Hình ảnh sản phẩm</label>
                            <input type="file" class="form-control" id="productImage" name="productImage" accept="image/*">
                            <small id="productImageHelp" class="form-text text-muted">Chọn một file hình ảnh đại diện cho sản phẩm (jpg, png, gif).</small>
                        </div>
                        <input type="hidden" class="form-control" id="productId" name="productId" value="<?=$product['id']?>">
                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
