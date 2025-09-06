

        <nav class="navbar slider">
            <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
                <!-- Indicators -->
                <ol class="carousel-indicators">
                <li data-target="#carouselExampleControls" data-slide-to="0" class="active"></li>
                <li data-target="#carouselExampleControls" data-slide-to="1"></li>
                <li data-target="#carouselExampleControls" data-slide-to="2"></li>
                </ol>
            
                <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="d-block w-150" src="<?=APPURL?>/Upload/banner1.png" alt="First slide">
                </div>
                <div class="carousel-item">
                    <img class="d-block w-150" src="<?=APPURL?>/Upload/banner2.jpg" alt="Second slide">
                </div>
                <div class="carousel-item">
                    <img class="d-block w-150" src="<?=APPURL?>/Upload/banner3.jpg" alt="Third slide">
                </div>
                </div>
                
                <!-- Control buttons -->
                <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
                </a>
            </div>
        </nav>
    
        <!--Sản phẩm mới-->
        <section>
            <div class="container text-center">
                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Truyện Mới nhất</h2>
                    <p><a href="#">Xem tất cả -></a></p>
                </div>
                <hr>
                <div class="row align-items-center">
                <?php foreach($dssp as $sp): ?>
                    <div class="col col-md-3 mb-5">
            <div class="product">
                <!-- Hình ảnh sản phẩm -->
                <img src="<?=APPURL?>/Upload/<?=$sp['image']?>" alt="Sản phẩm 1" class="img-fluid product-image">
                <!-- Tên sản phẩm -->
                <h5 class="product-name"><?=$sp['name']?></h5>
                <!-- Giá -->
                <p class="product-price"><?=number_format($sp['price'])?></p>
                <!-- Giảm giá -->
                <p class="product-discount">Giảm giá: 0%</p>
                 <!-- Biểu tượng thêm vào giỏ hàng -->
                <a href="<?=APPURL?>?url=product/addTocart/<?=$sp['id']?>" class="btn btn-yellow">
                    <i class="fas fa-cart-plus"></i> Thêm vào giỏ hàng
                </a>
                 <!-- Nút mua -->
                <a href="<?=APPURL?>?url=product/detail/<?=$sp['id']?>" class="btn btn-primary">Mua</a>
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
                    <h2>Truyện Bán Chạy</h2>
                    <p><a href="#">Xem tất cả -></a></p>
                </div>
                <hr>
                <div class="row align-items-center">
    <?php foreach($dssp as $sp): ?>
        <div class="col col-md-3 mb-5">
            <div class="product">
                <!-- Hình ảnh sản phẩm -->
                <img src="<?=APPURL?>/Upload/<?=$sp['image']?>" alt="Sản phẩm 1" class="img-fluid product-image">
                <!-- Tên sản phẩm -->
                <h5 class="product-name"><?=$sp['name']?></h5>
                <!-- Giá -->
                <p class="product-price"><?=number_format($sp['price'])?></p>
                <!-- Giảm giá -->
                <p class="product-discount">Giảm giá: 0%</p>
                 <!-- Biểu tượng thêm vào giỏ hàng -->
                <a href="<?=APPURL?>?url=product/addTocart/<?=$sp['id']?>" class="btn btn-yellow">
                    <i class="fas fa-cart-plus"></i> Thêm vào giỏ hàng
                </a>
                 <!-- Nút mua -->
                <a href="<?=APPURL?>?url=product/detail/<?=$sp['id']?>" class="btn btn-primary">Mua</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

            </div>
        </section>

