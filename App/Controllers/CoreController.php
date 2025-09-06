<?php
class CoreController
{
    public function loadView($viewName, $data=[])
    {
        extract($data);
        include_once "../App/Views/layout_header.php";
        include_once "../App/Views/$viewName.php";
        include_once "../App/Views/layout_footer.php";
    }
    public function loadViewAdmin($viewName, $data=[])
    {
        extract($data);
        if((($_SESSION['user']['rights']) !== 'admin'))
        {
            header('Location: '. APPURL);
        }
        include_once "../App/Views/header_admin.php";
        include_once "../App/Views/$viewName.php";
        include_once "../App/Views/footer_admin.php";
    }
    public function loadModel($modelName)
    {
        $model = $modelName."Model";
        return new $model();
    }
}

?>