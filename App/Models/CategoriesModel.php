<?php
class CategoriesModel extends CoreModel
{
    public function getAllCategories()
    {
        return $this->db->pdo_query("select * from categories");
    }
    public function addCategory($categoriesName)
    {
        $this->db->pdo_execute("insert into categories (name) values(?)", $categoriesName);
    }
    public function deleteCategory($id)
    {
        $countProduct = $this->db->pdo_query_one("select count(*) as count from products where categories_code = ?", $id);
        if($countProduct['count']>0)
        {
            $products = $this->db->pdo_query("select * from products where categories_code = ?",  $id);
            foreach($products as $product)
            {
                $this->db->pdo_execute("update products set categories_code = 9 where id = ?", $product['id']);
            }
        }else {
            return $this->db->pdo_execute("delete from categories where id = ?", $id);
        }
    }
    public function getCategoryById($id)
    {
        return $this->db->pdo_query_one("select * from categories where id = ?", $id);

    }
    public function updateCategory($categoryId, $categoryName)
    {
        return $this->db->pdo_execute("update categories set name = ? where id =?", $categoryName, $categoryId);
    }
}



?>