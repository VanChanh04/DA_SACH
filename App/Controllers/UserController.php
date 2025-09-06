<?php
class UserController extends CoreController
{
    public function login()
    {
        if($_SERVER['REQUEST_METHOD']== 'POST') 
        {
            $user = $this->loadModel('User');
            $result = $user->login($_POST['email'], $_POST['password']);
            if($result)
            {
                // echo "Đăng nhập thành công";
                $_SESSION['user'] = $result;
                header('Location: '. APPURL);
                return;
            }else{
                showNoti("Tài khoản không tồn tại hoặc sai mật khẩu", "danger");
            }
        }
        $this->loadView('User_login');
    }
    public function logout()
    {
        unset($_SESSION['user']);
        header('Location: '. APPURL);
    }
    public function regester()
    {
        if($_SERVER['REQUEST_METHOD']== 'POST') 
        {
            $user = $this->loadModel('User');
            
            if(!($checkEmail = $user->checkEmail($_POST['email'])))
            {
                $user->addUser($_POST['email'], $_POST['password'], "user");
                header('Location: '.APPURL.'?url=user/login');
            }
            else{
                showNoti("Email đã tồn tại vui lòng sử dụng email khác", "danger");
            }
            
        }
        $this->loadView('User_regester');
    }
    public function detailUser($id)
    {
        $userModel = $this->loadModel('User');
        $getUserById = $userModel->getUserById($id);
        $data['userById'] = $getUserById;   
        $this->loadViewAdmin('admin_client_detail', $data);
    }
    public function editUser($id)
    {
        $userModel = $this->loadModel('User');
        $getUserById = $userModel->getUserById($id);
        $data['userById'] = $getUserById;
        $this->loadViewAdmin('admin_client_update', $data);
    }
    public function updateUser()
    {
        if($_SERVER['REQUEST_METHOD'] == 'POST')
        {
            $userModel = $this->loadModel('User');
            $userId = $_POST['userId'];
            $userName = $_POST['userName'];
            $userPhone = $_POST['userPhone'];
            $userEmail = $_POST['userEmail'];
            $userAddress = $_POST['userAddress'];
            $userPassword = $_POST['userPassword'];
            $userModel->updateUser($userId, $userName, $userPhone, $userEmail, $userAddress, $userPassword);
            header('Location: '. APPURL . '?url=page/adminClient');
        }
    }
    public function lockedUser($id)
    {
        $userModel = $this->loadModel('User');
        $isLocked = $userModel->lockUser($id);
        $getStatus = $userModel->getUserById($id);
        if($getStatus['status'] == 'Locked')
        {
            header('Location: '. APPURL .'?url=page/adminClient&message=Đã khóa tài khoản '.$getStatus['email'].' thành công!');
        }else {
            echo "<script>alert('Có lỗi xảy ra khi khóa tài khoản.');</script>";
        }
    }
    public function unlockUser($id) 
    {
        $userModel = $this->loadModel('User');
        $isLocked = $userModel->unlockUser($id);
        $getStatus = $userModel->getUserById($id);
        if($getStatus['status'] == 'Active')
        {
            header('Location: '. APPURL .'?url=page/adminClient&message=Đã mở khóa tài khoản '.$getStatus['email'].' thành công!');
        }else {
            echo "<script>alert('Có lỗi xảy ra khi khóa tài khoản.');</script>";
        
        }

    }
    }

?>