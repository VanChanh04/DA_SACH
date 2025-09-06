
<div class="container">
      <section class="h-100 h-custom" style="background-color: #d2c9ff;">
        <div class="container py-5 h-100">
          <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col-12">
              <div class="card card-registration card-registration-2" style="border-radius: 15px;">
                <div class="card-body p-0">
                  <div class="row g-0">
                    <div class="col-lg-8">
                      <div class="p-5">
                        <div class="d-flex justify-content-between align-items-center mb-5">
                          <h1 class="fw-bold mb-0">Giỏ Hàng</h1>
                          <!-- <h6 class="mb-0 text-muted">3 items</h6> -->
                        </div>
                        <hr class="my-4">
                        
                        <?php 
                        $totalProduct = 0;
                        $totalPrice = 0;
                        $shiping = 20000;
                        foreach($cart as $item): ?>
                        <div class="row mb-4 d-flex justify-content-between align-items-center">
                          <div class="col-md-2 col-lg-2 col-xl-2">
                            <img
                              src="<?=APPURL?>Upload/<?=$item['image']?>"
                              class="img-fluid rounded-3" alt="Cotton T-shirt">
                          </div>
                          <div class="col-md-3 col-lg-3 col-xl-3">
                            <h6 class="text-muted"><?=$item['name']?></h6>
                            <!-- <h6 class="mb-0">Cotton T-shirt</h6> -->
                          </div>
                          <div class="col-md-1 col-lg-2 col-xl-2 d-flex">
                            <!-- <button data-mdb-button-init data-mdb-ripple-init class="btn btn-link px-2"
                              onclick="this.parentNode.querySelector('input[type=number]').stepDown()">
                              <i class="fas fa-minus"></i>
                            </button>
      
                            <input id="form1" min="1" name="quantity" value="<?=$item['quantity']?>" type="number"
                              class="form-control form-control-sm" />
      
                            <button data-mdb-button-init data-mdb-ripple-init class="btn btn-link px-2"
                              onclick="this.parentNode.querySelector('input[type=number]').stepUp()">
                              <i class="fas fa-plus"></i>
                            </button> -->
                            <div class="count-input">
                                <!-- Decrement button -->
                                <a href="<?=APPURL?>?url=product/cartItem/<?=$item['code_oder']?>/<?=$item['code_product']?>/less" type="button"
                                    class="btn btn-sm <?=($item['quantity']<=1)?'disabled':''?>" data-decrement="" aria-label="Decrement quantity"> -
                                </a>

                                <!-- Quantity input -->
                                <?=$item['quantity']?>

                                <!-- Increment button with a different icon -->
                                <a href="<?=APPURL?>?url=product/cartItem/<?=$item['code_oder']?>/<?=$item['code_product']?>/more" type="button"
                                    class="btn btn-icon" data-increment="" aria-label="Increment quantity">+
                                </a>
                            </div>

                          </div>
                          <div class="col-md-2 col-lg-2 col-xl-2 offset-lg-1">
                            <h6 class="mb-0"><?=number_format($item['price'])?>đ</h6>
                            <h6 class="mb-0"><?=number_format($item['price'] * $item['quantity'])?>đ</h6>
                          </div>
                          

                          <div class="col-md-1 col-lg-1 col-xl-1 text-end">
                            <a href="<?=APPURL?>?url=product/cartItem/<?=$item['code_oder']?>/<?=$item['code_product']?>/remove" class="text-muted"><i class="fas fa-times"></i></a>
                          </div>
                        </div>
                        <?php
                        $totalProduct+=$item['quantity'];
                        $totalPrice += $item['quantity'] * $item['price'];
                    endforeach; ?>
                        <hr class="my-4">
      
                        <div class="pt-5">
                          <h6 class="mb-0"><a href="#!" class="text-body"><i
                                class="fas fa-long-arrow-alt-left me-2"></i>Back to shop</a></h6>
                        </div>
                      </div>
                    </div>
                    <?php if(isset($vouchers['price_reduction']))
                    {
                      $down = $vouchers['price_reduction'];
                    }elseif(isset($vouchers['down'])) {
                      $down = min(($totalPrice + $shiping) * $vouchers['down']/100, $vouchers['minimize']); 
                    }
                    ?>

                    <div class="col-lg-4 bg-body-tertiary">
                      <div class="p-5">
                        <h3 class="fw-bold mb-5 mt-2 pt-1">Tổng Quan</h3>
                        <hr class="my-4">
      
                        <div class="d-flex justify-content-between mb-4">
                          <h5 class="text-uppercase">Số sản phẩm: <?=$totalProduct?></h5>
                          <h5><?=number_format($totalPrice)?> đ</h5>
                        </div>
                        
                        <h5 class="text-uppercase mb-3">Shipping</h5>
      
                        <div class="mb-4 pb-2">
                          <!-- <select data-mdb-select-init>
                            <option value="1">Standard-Delivery- €5.00</option>
                            <option value="2">Two</option>
                            <option value="3">Three</option>
                            <option value="4">Four</option>
                          </select> -->
                          <?=number_format($shiping)?> đ
                        </div>
                        <h5 class="text-uppercase mb-3">Giảm giá</h5>
      
                        <div class="mb-4 pb-2">
                          <!-- <select data-mdb-select-init>
                            <option value="1">Standard-Delivery- €5.00</option>
                            <option value="2">Two</option>
                            <option value="3">Three</option>
                            <option value="4">Four</option>
                          </select> -->
                          -<?=isset($vouchers)?number_format($down):'0'?> đ
                        </div>
      
                        <h5 class="text-uppercase mb-3">Mã giảm giá</h5>
      
                        <div class="mb-5">
                          <div data-mdb-input-init class="form-outline">
                            
                            <form action="<?=APPURL?>?url=order/addVoucher" method="POST">
                            <div class="input-group">
                            
                            <input type="text" id="form3Examplea2" name="voucher" class="form-control form-control-lg" value="<?=(isset($item['discount_code']))?$item['discount_code']: ''?>" placeholder="Nhập Voucher"/>
                            <input type="hidden" name="order_code" value="<?=$item['order_code']?>">
                            <button class="btn btn-primary" type="submit">Áp Dụng</button>
                            
                            </div>
                            <div class="mt-3"></div>
                            <?=checkNoti()?>
                            </form>
                            
                            
                          </div>
                        </div>
      
                        <hr class="my-4">
      
                        <div class="d-flex justify-content-between mb-5">
                          <h5 class="text-uppercase">Tống thanh toán</h5>
                          <h5><?=($totalProduct == 0)?'0': number_format($totalPrice + $shiping - (isset($vouchers)? $down : '0'))?> đ</h5>
                        </div>
      
                        <!-- Thanh toán Button -->
<button type="button" data-mdb-button-init data-mdb-ripple-init class="btn btn-warning btn-block btn-lg w-100" 
        data-mdb-ripple-color="yellow" data-bs-toggle="modal" data-bs-target="#paymentModal">
    Thanh Toán
</button>

<!-- Modal nhập thông tin thanh toán -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentModalLabel">Thông Tin Thanh Toán</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?=APPURL?>?url=order/addOrder" method="POST">
                    <div class="mb-3">
                        <label for="name" class="form-label">Họ và Tên</label>
                        <input type="text" class="form-control" id="name" name="name">
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Địa chỉ giao hàng</label>
                        <input type="text" class="form-control" id="address" name="address">
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Số điện thoại</label>
                        <input type="text" class="form-control" id="phone" name="phone">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email">
                    </div>
                    <div class="mb-3">
                        <label for="payment-method" class="form-label">Phương thức thanh toán</label>
                        <select class="form-control" id="payment-method" name="payment_method">
                            <option value="cash">Thanh toán khi nhận hàng</option>
                            <option value="online">Thanh toán online</option>
                        </select>
                    </div>
                    <input type="hidden" name="codeOrder" value="<?=$item['order_code']?>">
                    <input type="hidden" name="totalPrice" value="<?=$totalPrice + $shiping - (isset($vouchers)? $down : '0')?>">
                    <input type="hidden" name="quantityProduct" value="<?=$totalProduct?>">
                    <button type="submit" class="btn btn-primary w-100">Xác nhận thanh toán</button>
                </form>
            </div>
        </div>
    </div>
</div>

      </section>
    </div>  
