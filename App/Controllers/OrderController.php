<?php
class OrderController extends CoreController
{
    public function addVoucher()
        {
            if($_SERVER['REQUEST_METHOD'] == 'POST')
            {
                $order = $this->loadModel('Order');
                $voucher = $this->loadModel('Voucher');
                if($voucher->checkVoucher($_POST['voucher']))
                {
                    $order->addVoucher($_POST['order_code'], $_POST['voucher']);
                    showNoti("Thêm thành công mã giảm giá thành công", "cusses");
                } else {
                    showNoti("Mã giảm giá không tồn tại hoặc không hợp lệ", "warning");
                }
                header('location: '. APPURL .'?url=product/cart');
            }
        }
    public function addOrder()
    {
        if($_SERVER['REQUEST_METHOD'] == "POST")
        {
            $order = $this->loadModel('Order');
            $order->addOrder($_POST['codeOrder'], $_POST['totalPrice'], $_POST['quantityProduct']);
            showNoti("Đặt hàng thành công! Vui lòng theo dõi đơn hàng", "success");
            header('Location: '. APPURL);
        }
    }
    public function tracking()
    {
        $order = $this->loadModel('Order');
        $data['orderList']=$order->getOrderByUser($_SESSION['user']['id']);
        $this->loadView('order_tracking', $data);
    }
    public function updateStatusOrder($id) {
        $orderModel = $this->loadModel('Order');
         $orderModel->updateStatusOrder($id);
        
        header('Location: '. APPURL . '?url=page/adminOrder');
    }
    public function cancelOrder($id)
    {
        $orderModel = $this->loadModel('Order');
        $orderModel->cancelOrder($id);
        header('Location: '. APPURL . '?url=order/tracking');
    }
    public function orderDetail($id)
    {
        $orderModel = $this->loadModel('Order');
        $data['orderDetail'] = $orderModel->orderDetail($id);
        $this->loadViewAdmin('admin_orderDetail', $data);
    }

}

?>