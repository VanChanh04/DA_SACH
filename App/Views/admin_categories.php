
<?php checkNoti() ?>
            <!-- Nút thêm sản phẩm -->
            <div class="add-product-btn">
                <a href="<?=APPURL?>?url=category/addCategory" class="btn btn-primary mb-3" data-toggle="modal" data-target="#addCategoryModal">Thêm danh mục</a>
            </div>
            <div class="product-table">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tên danh mục</th>
                            <th>Ảnh</th>    
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($categoriesList as $itemcate):?>
                        <tr>
                            <td><?=$itemcate['id']?></td>
                            <td><?=$itemcate['name']?></td>
                            <td><img src="" alt="<?=$itemcate['image'] == null ? '...' : ''?>"></td>
                            <td>
                            <a href="<?=APPURL?>?url=categories/edit/<?=$itemcate['id']?>" class="btn btn-warning">Sửa</a>
                            <a href="<?=APPURL?>?url=categories/deleteCategory/<?=$itemcate['id']?>" class="btn btn-danger">Xóa</a>
                            </td>   
                        </tr>
                        <?php endforeach; ?>
                        <!-- Các sản phẩm khác sẽ được thêm vào đây -->
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <!-- Modal thêm sản phẩm -->
    <!-- Modal thêm danh mục -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCategoryModalLabel">Thêm danh mục mới</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?=APPURL?>?url=categories/addCategory" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="categoryName">Tên danh mục</label>
                        <input type="text" class="form-control" id="categoryName" name="categoryName" placeholder="Nhập tên danh mục" required>
                    </div>
                    <div class="form-group">
                        <label for="categoryImage">Hình ảnh danh mục</label>
                        <input type="file" class="form-control" id="categoryImage" name="categoryImage" accept="image/*">
                        <small id="categoryImageHelp" class="form-text text-muted">Chọn một file hình ảnh đại diện cho danh mục (jpg, png, gif).</small>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Thêm danh mục</button>
                </form>
            </div>
        </div>
    </div>
</div>

    <!-- Modal sửa sản phẩm -->
    <!-- <div class="modal fade" id="updateProductModal" tabindex="-1" aria-labelledby="updateProductModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addProductModalLabel">Chỉnh sửa sản phẩm</h5>
               
                    <button type="button" class="close ml-auto" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="productName">Mã sản phẩm</label>
                            <input type="text" class="form-control" id="productId" value="<?=$itempr['id']?>"  disabled>
                        </div>
                        <div class="form-group">
                            <label for="productName">Tên sản phẩm</label>
                            <input type="text" class="form-control" id="productName" placeholder="Nhập tên sản phẩm">
                        </div>
                        <div class="form-group">
                            <label for="productPrice">Giá</label>
                            <input type="number" class="form-control" id="productPrice" placeholder="Nhập giá sản phẩm">
                        </div>
                        <div class="form-group">
                            <label for="productQuantity">Số lượng</label>
                            <input type="number" class="form-control" id="productQuantity" placeholder="Nhập số lượng sản phẩm">
                        </div>
                        <div class="form-group">
                            <label for="productDescription">Mô tả sản phẩm</label>
                            <textarea class="form-control" id="productDescription" name="productDescription" rows="4" placeholder="Nhập mô tả về sản phẩm" required></textarea>
                            <small id="productDescriptionHelp" class="form-text text-muted">Hãy mô tả sản phẩm chi tiết, bao gồm tính năng và công dụng.</small>
                        </div>
                        <div class="form-group">
                            <label for="productImage">Hình ảnh sản phẩm</label>
                            <input type="file" class="form-control" id="productImage" name="productImage" accept="image/*" required>
                            <small id="productImageHelp" class="form-text text-muted">Chọn một file hình ảnh đại diện cho sản phẩm (jpg, png, gif).</small>
                        </div>
                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div> -->
