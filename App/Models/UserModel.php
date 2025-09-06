<?php
class UserModel extends CoreModel
{
    public function login($email, $password)
    {
        return $this->db->pdo_query_one("select * from user where email = ? and password = ?", $email, $password);
    }
    public function checkEmail($email)
    {
        return $this->db->pdo_query_one("select * from user where email = ?", $email);
    }
    public function addUser($email, $password, $rights)
    {
        return $this->db->pdo_execute("insert into user (`email`, `password`, `rights`) values(?, ?, ?)", $email, $password, $rights);
    }
    public function getCountUser()
    {
        // Thực hiện truy vấn SQL để lấy số lượng sản phẩm
        $result = $this->db->pdo_query("SELECT COUNT(*) AS total FROM user");
        
        // Trả về giá trị COUNT(*) từ kết quả truy vấn
        return $result[0]['total'];
    }
    public function getAllUser()
    {
        return $this->db->pdo_query("select * from user");
    }
    public function getUserbyId($id)
    {
        return $this->db->pdo_query_one("select * from user where id = ?", $id);
    }
    public function updateUser($userId, $userName, $userPhone, $userEmail, $userAddress, $userPassword) {
        return $this->db->pdo_query_one(
            "UPDATE user SET name = ?, phone = ?, email = ?, address = ?, password = ? WHERE id = ?", 
            $userName, $userPhone, $userEmail, $userAddress, $userPassword, $userId
        );
    }
    public function lockUser($id) {
        return $this->db->pdo_execute("update user set status = 'locked' where id = ?", $id);
    }
    public function unlockUser($id) {
        return $this->db->pdo_execute("update user set status = 'active' where id = ?", $id);
    }
}
?>