<?php
class CategoriesController extends CoreController
{
    public function addCategory()
    {
        if($_SERVER['REQUEST_METHOD'] == 'POST')
        {
            $categoriesModel = $this->loadModel('Categories');
            $categories = $categoriesModel->getAllCategories();
            $categoryName = $_POST['categoryName'];
            $exits = false;
            foreach($categories as $itemcate)
            {
                if($itemcate['name'] == $categoryName)
                {
                    $exits = true;
                    break;
                }
            }
            if($exits)
            {
                showNoti("Danh mục này đã tồn tại", "danger");

            }else {
                $categoriesModel->addCategory($categoryName);
                $exits = false;
            }
            
            
            header('Location: '. APPURL. '?url=page/adminCategories');
        }
    }
    public function deleteCategory($id)
    {
        $categoriesModel = $this->loadModel('Categories');
        $categoriesModel->deleteCategory($id);
        header('Location: '. APPURL . '?url=page/adminCategories');
    }
    public function edit($id)
    {
        $categoriesModel = $this->loadModel('Categories');
        $data['categories'] = $categoriesModel->getCategoryById($id);
        $this->loadViewAdmin('admin_categories_update', $data);
    }
    public function updateCategory()
    {
        if($_SERVER['REQUEST_METHOD'] == 'POST')
        {
            $categoriesModel = $this->loadModel('Categories');
            $categoryId = $_POST['categoryId'];
            $categoryName = $_POST['categoryName'];
            $categoriesModel->updateCategory($categoryId, $categoryName);
            header('Location: '. APPURL .'?url=page/adminCategories');
        }
        

    }
}

?>