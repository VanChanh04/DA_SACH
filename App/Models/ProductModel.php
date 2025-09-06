<?php
class ProductModel extends CoreModel
{
    public function getAll()
    {
        return $this->db->pdo_query("SELECT products.*, categories.name AS category_name
                                            FROM products
                                            INNER JOIN categories ON categories.id = products.categories_code
                                            ");
    }
    public function getProductDetail($productCode)
    {
        return $this->db->pdo_query_one("select * from products where id = ?", $productCode);
    }
    public function getCountProduct()
    {
        // Thực hiện truy vấn SQL để lấy số lượng sản phẩm
        $result = $this->db->pdo_query("SELECT COUNT(*) AS total FROM products");
        
        // Trả về giá trị COUNT(*) từ kết quả truy vấn
        return $result[0]['total'];
    }
    public function addProduct($productName, $productPrice, $productQuantity, $productDescription, $newFileName = null, $categoryId)
    {
        return $this->db->pdo_execute("insert into products (name, price, quantity, description, image, categories_code) values(?, ?, ?, ?, ?, ?)", $productName, $productPrice, $productQuantity, $productDescription, $newFileName, $categoryId);
    }
    public function getProductId($id)
    {
        return $this->db->pdo_query_one("select * from products where id= ?", $id);
    }
    public function updateProduct($productId, $productName, $productPrice, $productQuantity, $productDescription, $newFileName = null, $categoryId)
    {
        if($newFileName)
        {
            return $this->db->pdo_execute("update products set name = ?, price = ?, quantity = ?, description = ?, image = ?, categories_code where id =?", $productName, $productPrice, $productQuantity, $productDescription, $newFileName, $categoryId, $productId);
        }else {
            return $this->db->pdo_execute("update products set name = ?, price = ?, quantity = ?, description = ?, categories_code = ? where id =?", $productName, $productPrice, $productQuantity, $productDescription, $categoryId, $productId);
        }
    }
    public function deleteProduct($id)
    {
        return $this->db->pdo_execute("delete from products where id=?", $id);
    }

}

?>