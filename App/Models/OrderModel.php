<?php
class OrderModel extends CoreModel
{
    public function getCartByUser($id)
    {
        return $this->db->pdo_query_one("select * from cart where user_code = ? and status = 'gio-hang'", $id);
    }
    public function addCart($code_user)
    {
        return $this->db->pdo_execute("insert into cart(`user_code`) values(?)", $code_user);
    }
    public function addProduct($orderCode, $productCode)
    {
        $result = $this->hasCart($orderCode, $productCode);
        if($result)
        {
            return $this->db->pdo_execute("update order_detail set quantity = quantity + 1 where code_oder = ? and code_product = ?", $orderCode, $productCode);
        }

        return $this->db->pdo_execute("insert into order_detail (`code_oder`, `code_product`) values(?, ?)", $orderCode, $productCode);
    }
    public function hasCart($orderCode, $productCode)
    {
        return $this->db->pdo_query_one("select * from order_detail where code_oder = ? and code_product = ?", $orderCode, $productCode);
    }
    public function getProductInCart($userCode)
    {
        return $this->db->pdo_query("select cart.order_code, cart.discount_code, product.id, product.name, product.image, product.price, detail.quantity, product.quantity as soLuong, detail.code_oder, detail.code_product from cart inner join order_detail detail on cart.order_code = detail.code_oder inner join products product on product.id = detail.code_product where cart.user_code = ? and cart.status = 'gio-hang'", $userCode);
    }
    public function removeItem($orderCode, $productCode)
    {
        return $this->db->pdo_execute("DELETE FROM order_detail WHERE code_oder = ? AND code_product = ?", $orderCode, $productCode);

    }
    public function addVoucher($orderCode, $voucher)
    {
        return $this->db->pdo_execute("update cart set discount_code = ? where order_code = ?", $voucher, $orderCode);
    }
    public function increaseItem($orderCode, $productCode)
    {
        return $this->db->pdo_execute("update order_detail set quantity=quantity + 1 where code_oder = ? and code_product = ?", $orderCode, $productCode);
    }
    public function decreaseItem($orderCode, $productCode)
    {
        return $this->db->pdo_execute("update order_detail set quantity=quantity - 1 where code_oder = ? and code_product = ?", $orderCode, $productCode);
    }
    public function addOrder($orderCode, $totalPrice, $quantityProduct)
    {

       $this->db->pdo_execute("update cart set quantity = ?, total = ?, date = ?, status = 'cho-xac-nhan' where order_code = ?", $quantityProduct, $totalPrice, date('y-m-d h:i:s'), $orderCode);
       $this->db->pdo_execute("update order_detail detail set price = (select price from products product where detail.code_product = product.id) where code_oder = ?", $orderCode);
    }
    public function getOrderByUser($id)
    {
        return $this->db->pdo_query("select * from cart where user_code = ? and status != 'gio-hang'", $id);
    }
    public function getCountOrder()
    {
        // Thực hiện truy vấn SQL để lấy số lượng sản phẩm
        $result = $this->db->pdo_query("SELECT COUNT(*) AS total FROM cart");
        
        // Trả về giá trị COUNT(*) từ kết quả truy vấn
        return $result[0]['total'];
    }
    public function getOrder()
    {
        return $this->db->pdo_query("SELECT cart.order_code, user.name, cart.status FROM cart 
            INNER JOIN user ON cart.user_code = user.id");
    }
    public function updateStatusOrder($id)
{
    $result = $this->db->pdo_query_one("select * from cart where order_code = ?", $id);

    // Kiểm tra nếu không tìm thấy đơn hàng
    if (!$result) {
        return false; // Trả về false nếu không tìm thấy đơn hàng
    }

    var_dump($result); // Debug thông tin đơn hàng

    // Kiểm tra trạng thái hiện tại và cập nhật
    if ($result['status'] === 'cho-xac-nhan') {
        return $this->db->pdo_execute("update cart set status = 'cho-giao-hang' where order_code = ?", $id);
    } elseif ($result['status'] == 'cho-giao-hang') {
        return $this->db->pdo_execute("update cart set status = 'giao-hang-thanh-cong' where order_code = ?", $id);
    }

    }
    public function cancelOrder($id)
    {
        $this->db->pdo_execute("update cart set status = 'huy-don' where order_code = ?", $id);
    }
    public function orderDetail($id)
    {
        return $this->db->pdo_query_one("SELECT cart.order_code, cart.total, cart.date, cart.status, user.name AS user_name, 
                GROUP_CONCAT(products.name SEPARATOR ', ') AS product_names, 
                GROUP_CONCAT(order_detail.quantity SEPARATOR ', ') AS quantities, 
                GROUP_CONCAT(order_detail.price SEPARATOR ', ') AS prices 
                FROM cart 
                INNER JOIN order_detail ON cart.order_code = order_detail.code_oder 
                INNER JOIN user ON cart.user_code = user.id 
                INNER JOIN products ON order_detail.code_product = products.id 
                WHERE cart.order_code = ? 
                GROUP BY cart.order_code, cart.total, cart.date, cart.status, user.name
                ", $id);
    }

}


?>