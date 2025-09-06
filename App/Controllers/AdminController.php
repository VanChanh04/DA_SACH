<?php
include_once "../App/controllers/CoreController.php";
class AminController extends CoreController
{
    public function dashboard()
    {
        $this->loadViewAdmin('admin_dashdoard');
    }
}

?>