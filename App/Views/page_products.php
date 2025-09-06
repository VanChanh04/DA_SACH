<!--Sản phẩm mới-->
<section>
    <div class="container text-center">
        <hr>
        <div class="d-flex justify-content-between align-items-center">
            <h2>Detective Conan</h2>
            <p><a href="#">Xem tất cả -></a></p>
        </div>
        <hr>
        <div class="row align-items-center">
            <?php foreach($dssp as $sp): ?>

            <div class="col col-md-3 mb-5">
                <div class="product">
                    <!-- Hình ảnh sản phẩm -->
                    <img src="<?=APPURL?>/Upload/<?=$sp['image']?>" alt="Sản phẩm 1" class="img-fluid">
                    <!-- Tên sản phẩm -->
                    <h5 class="product-name"><?=$sp['name']?></h5>
                    <!-- Giá -->
                    <p class="product-price">Giá: <?=$sp['price']?> VNĐ</p>
                    <!-- Giảm giá -->
                    <p class="product-discount">Giảm giá: 0%</p>
                    <!-- Biểu tượng thêm vào giỏ hàng -->
                    <button class="btn btn-yellow">
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ hàng
                    </button>
                    <!-- Nút mua -->
                    <a href="index.php?action=detail&id=<?=$id ?>"><button class="btn btn-primary">Mua</button></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!--Sản phẩm bán chạy-->
<section>
    <div class="container text-center">
        <hr>
        <div class="d-flex justify-content-between align-items-center">
            <h2>One Piece</h2>
            <p><a href="#">Xem tất cả -></a></p>
        </div>
        <hr>
        <div class="row align-items-center">
            <?php foreach($dssp as $sp): ?>
            <div class="col col-md-3 mb-5">
                <div class="product">
                    <!-- Hình ảnh sản phẩm -->
                    <img src="<?=APPURL?>/Upload/<?=$sp['image']?>" alt="Sản phẩm 1" class="img-fluid">
                    <!-- Tên sản phẩm -->
                    <h5 class="product-name"><?=$sp['name']?></h5>
                    <!-- Giá -->
                    <p class="product-price">Giá: <?=$sp['price']?> VNĐ</p>
                    <!-- Giảm giá -->
                    <p class="product-discount">Giảm giá: 0%</p>
                    <!-- Biểu tượng thêm vào giỏ hàng -->
                    <button class="btn btn-yellow">
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ hàng
                    </button>
                    <!-- Nút mua -->
                    <button class="btn btn-primary">Mua</button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!--Sản phẩm Naruto-->
<section>
    <div class="container text-center">
        <hr>
        <div class="d-flex justify-content-between align-items-center">
            <h2>Naruto</h2>
            <p><a href="#">Xem tất cả -></a></p>
        </div>
        <hr>
        <div class="row align-items-center">
            <?php foreach($dssp as $sp): ?>
            <div class="col col-md-3 mb-5">
                <div class="product">
                    <!-- Hình ảnh sản phẩm -->
                    <img src="<?=APPURL?>/Upload/<?=$sp['image']?>" alt="Sản phẩm 1" class="img-fluid">
                    <!-- Tên sản phẩm -->
                    <h5 class="product-name"><?=$sp['name']?></h5>
                    <!-- Giá -->
                    <p class="product-price">Giá: <?=$sp['price']?> VNĐ</p>
                    <!-- Giảm giá -->
                    <p class="product-discount">Giảm giá: 0%</p>
                    <!-- Biểu tượng thêm vào giỏ hàng -->
                    <button class="btn btn-yellow">
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ hàng
                    </button>
                    <!-- Nút mua -->
                    <button class="btn btn-primary">Mua</button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>