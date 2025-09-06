

    <!-- Modal sửa sản phẩm -->
    <div class="" id="updateProductModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title mb-3" id="addProductModalLabel"><strong>Chỉnh sửa danh mục</strong></h5>
                    <!-- Thêm lớp ml-auto để đẩy nút Close sang cuối dòng -->
                    <button type="button" class="close ml-auto" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?=APPURL?>?url=categories/updateCategory" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="productName">Mã danh mục</label>
                            <input type="text" class="form-control" id="productId" value="<?=$categories['id']?>" disabled>
                            
                        </div>
                        <div class="form-group">
                            <label for="productName">Tên danh mục</label>
                            <input type="text" class="form-control" id="productName" name="categoryName" value="<?=$categories['name']?>" placeholder="Nhập tên sản phẩm">
                        </div>
                        <div class="form-group">
                            <label for="productImage">Hình ảnh danh mục</label>
                            <input type="file" class="form-control" id="categoryImage" name="productImage" accept="image/*">
                            <small id="productImageHelp" class="form-text text-muted">Chọn một file hình ảnh đại diện cho danh mục (jpg, png, gif).</small>
                        </div>
                        <input type="hidden" class="form-control" id="productId" name="categoryId" value="<?=$categories['id']?>">
                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
