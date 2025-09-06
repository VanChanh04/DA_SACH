

            <!-- Nút thêm sản phẩm -->
            <div class="add-product-btn">
                <a href="<?=APPURL?>?url=product/addProduct" class="btn btn-primary mb-3">Thêm sản phẩm</a>
            </div>

            <!-- Bảng quản lý sản phẩm -->
            <div class="product-table">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Danh mục</th>
                            <th>Tên sản phẩm</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($dssp as $itempr):?>
                        <tr>
                            <td><?=$itempr['id']?></td>
                            <td><?=$itempr['category_name']?></td>
                            <td><?=$itempr['name']?></td>
                            <td><?=$itempr['price']?> VND</td>
                            <td><?=$itempr['quantity']?></td>
                            <td>
                            <a href="<?=APPURL?>?url=product/edit/<?=$itempr['id']?>" class="btn btn-warning">Sửa</a>
                            <a href="<?=APPURL?>?url=product/deleteProduct/<?=$itempr['id']?>" class="btn btn-danger">Xóa</a>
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
    <!-- <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addProductModalLabel">Thêm sản phẩm mới</h5>
              
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="#" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="productName">Tên sản phẩm</label>
                            <input type="text" class="form-control" id="productName" name="productName" placeholder="Nhập tên sản phẩm">
                        </div>
                        <div class="form-group">
                            <label for="productPrice">Giá</label>
                            <input type="number" class="form-control" id="productPrice" name="productPrice" placeholder="Nhập giá sản phẩm">
                        </div>
                        <div class="form-group">
                            <label for="productQuantity">Số lượng</label>
                            <input type="number" class="form-control" id="productQuantity" name="productQuantity" placeholder="Nhập số lượng sản phẩm">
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
                        <button type="submit" class="btn btn-primary mt-3">Thêm sản phẩm</button>
                    </form>
                </div>
            </div>
        </div>
    </div> -->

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
