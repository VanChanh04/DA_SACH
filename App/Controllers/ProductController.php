<?php
class ProductController extends CoreController
{
    public function addTocart($productCode)
    {
        // echo "thêm sản phẩm". $id;
        // Đã đăng nhập lưu vào database
        if(isset($_SESSION['user']))
        {
            $code_user = $_SESSION['user']['id'];
            $order = $this->loadModel('Order');
            $cart = $order->getCartByUser($_SESSION['user']['id']);
            if(!$cart)
            {
                $order->addCart($code_user);
                $cart = $order->getCartByUser($_SESSION['user']['id']);
            }
            $order->addProduct($cart['order_code'], $productCode);
            
        }else{
            if(!isset($_SESSION['cart']))
            {
                $_SESSION['cart'] = [];
            }
            $find = false;
            $i = 0;
            foreach($_SESSION['cart'] as $sp)
            {
                if($sp['productCode'] == $productCode)
                {
                    $_SESSION['cart'][$i]['quantity']++;
                    $find = true;
                    break;
                }
                $i++;
            }
            if( !$find )
            {
                array_push($_SESSION['cart'], [
                    "productCode"=> $productCode,
                    "quantity" => 1,
                ]);
                
            }
        }
        echo "<pre>";
        print_r($_SESSION['cart']);
        echo "</pre>";
        header('Location: '.APPURL);
        // Chưa đăng nhập lưu vào sesssion
    }
   
    public function cart()
        {
            $order = $this->loadModel('Order');
            $voucher = $this->loadModel('Voucher');
            if(isset($_SESSION['user']))
            {
                $cart = $order->getProductInCart($_SESSION['user']['id']);
                // echo "<pre>";
                // print_r($cart);
                // echo "</pre>";
                if(isset($cart[0]['discount_code']))
                {
                    $data['vouchers'] = $voucher->getById($cart[0]['discount_code']);
                }
                
             }
            // else
            // {
            //     $cart = $order->getCartNoUser($_SESSION['cart']['productCode']);
            //     $data['cart'] = $cart;
            // }
            $data['cart'] = $cart;
            $this->loadView('product_cart', $data);
        }
        public function cartItem($orderCode, $productCode, $active)
        {
            $order = $this->loadModel('Order');
            if($active == "more")
            {
                $order->increaseItem($orderCode, $productCode);
            }
            else 
            {
                $order->decreaseItem($orderCode, $productCode);
            }
            if($active=='remove')
            {
                $order->removeItem($orderCode, $productCode);
            }
            header('Location: '.APPURL.'?url=product/cart');
        }
        public function detail($productCode)
        {
            $detail = $this->loadModel('Product');
            $getProductDetail = $detail->getProductDetail($productCode);
            $data['productDetail'] = $getProductDetail;
            $this->loadView('product_detail', $data);
        }
        public function edit($id)
        {
            $loadProduct = $this->loadModel('Product');
            $productId = $loadProduct->getProductId($id);
            $categoriesModel = $this->loadModel('Categories');
            $data['categories'] = $categoriesModel->getAllCategories();
            $data['product'] = $productId;  
            $this->loadViewAdmin('admin_product_update', $data);
        }
            // Phương thức để xử lý việc tải lên và cập nhật sản phẩm
            public function updateProduct() {
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    // Lấy thông tin từ POST
                    $updateModel = $this->loadModel('Product');
                    $categoryId = $_POST['categoryId'];
                    $productId = $_POST['productId'];
                    $productName = $_POST['productName'];
                    $productPrice = $_POST['productPrice'];
                    $productQuantity = $_POST['productQuantity'];
                    $productDescription = $_POST['productDescription'];
            
                    // Biến để lưu tên ảnh mới
                    $newFileName = null;  // Mặc định không có file ảnh
            
                    // Kiểm tra nếu có ảnh được tải lên
                    if (isset($_FILES['productImage']) && $_FILES['productImage']['error'] == 0) {
                        // Lấy thông tin file ảnh
                        $productImage = $_FILES['productImage'];
                        $fileName = $productImage['name'];
                        $fileTmpPath = $productImage['tmp_name'];
                        $fileSize = $productImage['size'];
                        $fileType = $productImage['type'];
            
                        // Kiểm tra kiểu file (chỉ cho phép ảnh)
                        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                        if (!in_array($fileType, $allowedTypes)) {
                            echo "<script>alert('Chỉ cho phép tải lên ảnh (JPEG, PNG, GIF).');</script>";
                            return;
                        } else {
                            // Kiểm tra kích thước file (giới hạn 5MB)
                            $maxFileSize = 5 * 1024 * 1024; // 5MB
                            if ($fileSize > $maxFileSize) {
                                echo "<script>alert('File quá lớn, vui lòng chọn file nhỏ hơn 5MB.');</script>";
                                return;
                            } else {
                                // Đặt tên mới cho file để tránh trùng lặp
                                $newFileName = time() . "_" . $fileName;
            
                                // Đường dẫn lưu ảnh
                                $uploadDir = '../Public/Upload/';
                                $uploadPath = $uploadDir . $newFileName;
            
                                // Di chuyển file từ thư mục tạm vào thư mục uploads
                                if (!move_uploaded_file($fileTmpPath, $uploadPath)) {
                                    echo "<script>alert('Có lỗi khi tải ảnh lên.');</script>";
                                    return;
                                }
                            }
                        }
                    }
            
                    // Cập nhật thông tin sản phẩm
                    $isUpdated = $updateModel->updateProduct($productId, $productName, $productPrice, $productQuantity, $productDescription, $newFileName, $categoryId);
            
                    header('Location: '. APPURL .'?url=page/adminProduct');
                }
            }
            public function addProduct()
            {
                $categoriesModel = $this->loadModel('Categories');
                $data['categories'] = $categoriesModel->getAllCategories();
                if($_SERVER['REQUEST_METHOD'] == 'POST')
                {
                            $productModel = $this->loadModel('Product');
                            $categoryId = $_POST['categoryId'];
                            $productName = $_POST['productName'];
                            $productPrice = $_POST['productPrice'];
                            $productQuantity = $_POST['productQuantity'];
                            $productDescription = $_POST['productDescription'];
                            if (isset($_FILES['productImage']) && $_FILES['productImage']['error'] == 0) {
                                // Lấy thông tin file ảnh
                                $productImage = $_FILES['productImage'];
                                $fileName = $productImage['name'];
                                $fileTmpPath = $productImage['tmp_name'];
                                $fileSize = $productImage['size'];
                                $fileType = $productImage['type'];
                    
                                // Kiểm tra kiểu file (chỉ cho phép ảnh)
                                $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                                if (!in_array($fileType, $allowedTypes)) {
                                    echo "<script>alert('Chỉ cho phép tải lên ảnh (JPEG, PNG, GIF).');</script>";
                                    return;
                                } else {
                                    // Kiểm tra kích thước file (giới hạn 5MB)
                                    $maxFileSize = 5 * 1024 * 1024; // 5MB
                                    if ($fileSize > $maxFileSize) {
                                        echo "<script>alert('File quá lớn, vui lòng chọn file nhỏ hơn 5MB.');</script>";
                                        return;
                                    } else {
                                        // Đặt tên mới cho file để tránh trùng lặp
                                        $newFileName = time() . "_" . $fileName;
                    
                                        // Đường dẫn lưu ảnh
                                        $uploadDir = '../Public/Upload/';
                                        $uploadPath = $uploadDir . $newFileName;
                    
                                        // Di chuyển file từ thư mục tạm vào thư mục uploads
                                        if (!move_uploaded_file($fileTmpPath, $uploadPath)) {
                                            echo "<script>alert('Có lỗi khi tải ảnh lên.');</script>";
                                            return;
                                        }
                                    }
                                }
                            }
                            $productModel->addProduct($productName, $productPrice, $productQuantity, $productDescription, $newFileName, $categoryId);
                            header('Location: '. APPURL . '?url=page/adminProduct');
                } 
                $this->loadViewAdmin('admin_product_add', $data);
            }
            public function deleteProduct($id)
            {
                // Tải model Product
                $productModel = $this->loadModel('Product');
                
                // Lấy tên file ảnh của sản phẩm trước khi xóa
                $product = $productModel->getProductId($id);  // Giả sử bạn có một phương thức để lấy sản phẩm theo ID
                
                if ($product) {
                    // Đường dẫn đến ảnh sản phẩm
                    $imagePath = '../Public/Upload/' . $product['image'];
                    
                    // Kiểm tra nếu file ảnh tồn tại, sau đó xóa
                    if (file_exists($imagePath)) {
                        unlink($imagePath); // Xóa file ảnh
                    }

                    // Sau khi xóa ảnh, xóa sản phẩm khỏi cơ sở dữ liệu
                    $productModel->deleteProduct($id);
                }

                // Chuyển hướng về trang quản lý sản phẩm sau khi xóa
                header('Location: '. APPURL . '?url=page/adminProduct');
            }

            
}

?>