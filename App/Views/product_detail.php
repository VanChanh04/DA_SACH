<div class="container mt-5">
        <div class="row">
            <!-- Product Images -->
            <div class="col-md-6 mb-4">
                <img src="<?=APPURL?>Upload/<?=$productDetail['image'] ?>" alt="Product" class="img-fluid rounded mb-3 product-image" id="mainImage">
            </div>
    
            <!-- Product Details -->
            <div class="col-md-6">
                <h2 class="mb-3"><?=$productDetail['name'] ?></h2>
                <!-- <p class="text-muted mb-4">SKU: WH1000XM4</p> -->
                <div class="mb-3">
                    <p class="text-muted mb-4">Tác giả: Gosho Aoyama</p>
                    <p class="text-muted mb-4">Dịch giả: NXB Kim Đồng</p>
                </div>
                <div class="mb-3">
                    <span class="h4 me-2"><?=number_format($productDetail['price']);?> đ</span>
                    <span class="text-muted"><s>100,00 đ</s></span>
                </div>
                <span class="h4 me-2">Mô tả:</span>
                <p class="mb-4"><?=$productDetail['description'] ?></p>
    
                <!-- Số lượng -->
                <div class="mb-4 d-flex align-items-center">
                    <label for="quantity" class="form-label me-2">Số lượng:</label>
                    <button class="btn btn-outline-secondary" id="decreaseQuantity">-</button>
                    <input type="text"  class="form-control mx-2 text-center" id="quantity" value="1" min="1" style="width: 80px;">
                    <button class="btn btn-outline-secondary" id="increaseQuantity">+</button>
                </div>
    
                <!-- Biểu tượng thêm vào giỏ hàng -->
                <a href="<?=APPURL?>?url=product/addTocart/<?=$sp['id']?>" class="btn btn-yellow">
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ hàng
                    </a>
                <!-- Nút mua -->
                <button class="btn btn-primary">Mua</button>
            </div>
        </div>
    </div>
    <section>
        <div class="container text-center">
            <hr>
            <div class="d-flex justify-content-between align-items-center">
                <h2>Truyện Liên Quan</h2>
                <p><a href="#">Xem tất cả -></a></p>
            </div>
            <hr>
            <div class="row align-items-center">
                <div class="col col-md-3 mb-5">
                    <div class="product">
                        <!-- Hình ảnh sản phẩm -->
                        <img src="<?=APPURL?>Upload/detective-conan-ep-87.jpg" alt="Sản phẩm 1" class="img-fluid">
                        <!-- Tên sản phẩm -->
                        <h5 class="product-name">Thám Tử Lừng Danh Conan Tập 87 (Tái Bản 2023)</h5>
                        <!-- Giá -->
                        <p class="product-price">Giá: 25.000 VNĐ</p>
                        <!-- Giảm giá -->
                        <p class="product-discount">Giảm giá: 10%</p>
                         <!-- Biểu tượng thêm vào giỏ hàng -->
                         <button class="btn btn-yellow">
                            <i class="fas fa-cart-plus"></i> Thêm vào giỏ hàng
                        </button>
                        <!-- Nút mua -->
                        <button class="btn btn-primary">Mua</button>
                    </div>
                </div>
    
                <div class="col col-md-3 mb-5">
                    <div class="product">
                        <!-- Hình ảnh sản phẩm -->
                        <img src="<?=APPURL?>Upload/detective-conan-ep-06.jpg" alt="Sản phẩm 1" class="img-fluid">
                        <!-- Tên sản phẩm -->
                        <h5 class="product-name">Thám Tử Lừng Danh Conan Tập 06 (Tái Bản 2023)</h5>
                        <!-- Giá -->
                        <p class="product-price">Giá: 25.000 VNĐ</p>
                        <!-- Giảm giá -->
                        <p class="product-discount">Giảm giá: 10%</p>
                        <!-- Biểu tượng thêm vào giỏ hàng -->
                        <button class="btn btn-yellow">
                            <i class="fas fa-cart-plus"></i> Thêm vào giỏ hàng
                        </button>
                        <!-- Nút mua -->
                        <button class="btn btn-primary">Mua</button>
                        
                    </div>
                </div>

                <div class="col col-md-3 mb-5">
                    <div class="product">
                        <!-- Hình ảnh sản phẩm -->
                        <img src="<?=APPURL?>Upload/detective-conan-ep-34.jpg" alt="Sản phẩm 1" class="img-fluid">
                        <!-- Tên sản phẩm -->
                        <h5 class="product-name">Thám Tử Lừng Danh Conan Tập 34 (Tái Bản 2023)</h5>
                        <!-- Giá -->
                        <p class="product-price">Giá: 25.000 VNĐ</p>
                        <!-- Giảm giá -->
                        <p class="product-discount">Giảm giá: 10%</p>
                        <!-- Biểu tượng thêm vào giỏ hàng -->
                        <button class="btn btn-yellow">
                            <i class="fas fa-cart-plus"></i> Thêm vào giỏ hàng
                        </button>
                        <!-- Nút mua -->
                        <button class="btn btn-primary">Mua</button>
                        
                    </div>
                </div>

                <div class="col col-md-3 mb-5">
                    <div class="product">
                        <!-- Hình ảnh sản phẩm -->
                        <img src="<?=APPURL?>Upload/detective-conan-ep-66.jpg" alt="Sản phẩm 1" class="img-fluid">
                        <!-- Tên sản phẩm -->
                        <h5 class="product-name">Thám Tử Lừng Danh Conan Tập 66 (Tái Bản 2023)</h5>
                        <!-- Giá -->
                        <p class="product-price">Giá: 25.000 VNĐ</p>
                        <!-- Giảm giá -->
                        <p class="product-discount">Giảm giá: 10%</p>
                        <!-- Biểu tượng thêm vào giỏ hàng -->
                        <button class="btn btn-yellow">
                            <i class="fas fa-cart-plus"></i> Thêm vào giỏ hàng
                        </button>
                        <!-- Nút mua -->
                        <button class="btn btn-primary">Mua</button>
                        
                    </div>
                </div>
                

            </div>
        </div>
    </section>

    <div class="container-fluid container" style="background-color: #fff">
        <div class="bbook-detail-left">
            <p class="bbook-info">THÔNG TIN CHI TIẾT</p>
            <div class="bbook-detail-left-1">
                <div class="bbook-detail-left-1-1">
                    <ul>
                            <li class="item-p">
                                Nhà xuất bản:
                                    <a href="/nha-xuat-ban/nxb-kim-dong-pub1598/p1"> NXB Kim Đồng</a>
                            </li>
                                <li class="item-p">
                                    Ngày xuất bản:
                                    03/03/2023
                                </li>
                            <li class="item-p">
                                Nhà phát hành:
                                    <a href="/nha-cung-cap/nxb-kim-dong-sup5929/p1">NXB Kim Đồng</a>
                            </li>
                        <li class="item-p">
                            Kích thước:  đóng hàng (RxDxC)
                                <span>
                                    11.3 x 17.6 x 1.5 cm
                                </span>
                        </li>

                            <li class="item-p">
                                Số trang:
                                    <span>
                                        184 trang
                                    </span>
                            </li>
                        <li class="item-p">
                            Trọng lượng:
                                <span>
                                    334 gram
                                </span>
                        </li>

                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div id="BBxuComent" class="p-comment book-rate container mt-5">
        <div class=" b-rate container-fluid">
            <div class="header ">
                <p>NHẬN XÉT CỦA KHÁCH HÀNG</p>
            </div>
        </div>

        <form id="comment-form" ng-show="UserID!=-1 &amp;&amp; showcomment" class="ng-pristine ng-valid ng-hide">
            <div class="comment-form">
                <div class="comment-from-left">
                    <div class="rating-number-title">
                        <strong>Đánh giá</strong>
                    </div>
                    <!-- <div class="rating-number">
                        <span class="star-rating-control"><div class="rating-cancel"><a title="Cancel Rating"></a></div><div class="star-rating rater-0 star star-rating-applied star-rating-live"><a title="1">1</a></div><div class="star-rating rater-0 star star-rating-applied star-rating-live"><a title="2">2</a></div><div class="star-rating rater-0 star star-rating-applied star-rating-live"><a title="3">3</a></div><div class="star-rating rater-0 star star-rating-applied star-rating-live"><a title="4">4</a></div><div class="star-rating rater-0 star star-rating-applied star-rating-live"><a title="5">5</a></div></span><input name="rdoRating" type="radio" class="star star-rating-applied" value="1" style="display: none;">
                        <input name="rdoRating" type="radio" class="star star-rating-applied" value="2" style="display: none;">
                        <input name="rdoRating" type="radio" class="star star-rating-applied" value="3" style="display: none;">
                        <input name="rdoRating" type="radio" class="star star-rating-applied" value="4" style="display: none;">
                        <input name="rdoRating" type="radio" class="star star-rating-applied" value="5" style="display: none;">
                    </div> -->
                    <div class="cl"></div>
                    <!-- <div class="rating-title">
                        <input class="required form-control" id="CommentTitle" name="CommentTitle" placeholder="Tiêu đề" style="border: solid 1px #ccc;box-shadow: none;" type="text" value="">
                    </div> -->
                    <div class="rating-des">
                        <textarea class="required form-control" cols="20" id="CommentDescription" name="CommentDescription" placeholder="Nội dung" rows="2" style="border: solid 1px #ccc;box-shadow: none;"></textarea>
                    </div>
                    <div class="comment-btn">
                        <input type="button" class="btn btn-primary" value="Gửi nhận xét">
                    </div>
                </div>
            </div>
        </form>

        <div class="cl"></div>

    </div>