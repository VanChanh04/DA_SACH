<?php
include_once "../App/controllers/CoreController.php";
class PageController extends CoreController
{
    public function index()
    {
        // echo "Trang Chủ";
        $products = $this->loadModel("Product");
        $data["dssp"] = $products->getAll();
        $this->loadView('page_index', $data);
    }
    public function products()
    {
        $products = $this->loadModel("Product");
        $data["dssp"] = $products->getAll();
        $this->loadView('page_products', $data);
    }
    public function contact()
    {
        $this->loadView('page_contact');
    }

    public function about()
    {
        $this->loadView('page_about');
    }
    public function dashboard()
    {
        // Lấy model Product
        $productModel = $this->loadModel("Product");
        $userModel = $this->loadModel("User");
        $orderModel = $this->loadModel("Order");
        
        // Gọi phương thức getCountProduct() để lấy số lượng sản phẩm
        $countProduct = $productModel->getCountProduct();
        $countUser = $userModel->getCountUser();
        $countOrder = $orderModel->getCountOrder();
        // In số lượng sản phẩm (bây giờ $countProduct là giá trị, không phải đối tượng)
        // Hiển thị số lượng sản phẩm ra màn hình
        
        // Hoặc nếu bạn cần truyền vào view
        $data['count'] = $countProduct;
        $data['countUser'] = $countUser;
        $data['countOrder'] = $countOrder;
        $this->loadViewAdmin('admin_dashboard', $data);
    }

    public function adminClient ()
    {
        $userModel = $this->loadModel('User');
        $getUser = $userModel->getAllUser();
        $data['allUser'] = $getUser;
        $this->loadViewAdmin('admin_client', $data);
    }
    public function adminProduct ()
    {
        $products = $this->loadModel("Product");
        $data["dssp"] = $products->getAll();
        $this->loadViewAdmin('admin_product', $data);
    }
    public function adminOrder ()
    {
        $orderModel = $this->loadModel('Order');
        $data['orderList'] = $orderModel->getOrder();
        $this->loadViewAdmin('admin_order', $data);
    }
    public function adminCategories ()
    {
        $categoriesModel = $this->loadModel('Categories');
        $data['categoriesList'] = $categoriesModel->getAllCategories();
        $this->loadViewAdmin('admin_categories', $data);
    }
}

?>