<?php
class VoucherModel extends CoreModel
{
    public function checkVoucher($discountCode)
    {
        $voucher = $this->db->pdo_query_one('select * from discount where discount_code = ?', $discountCode);
        if(!$voucher['discount_code'])
        {
            return false;
        }
        if($voucher['quantity'] < 0)
        {
            
            return false;
        }
        // $now = new DateTime();
        // if(!(new DateTime($voucher['start_date']) <= $now && $now <= new DateTime($voucher['end_date'])))
        // {
        //     return false;
        // }
        return true;
    }
    public function getById($discountCode)
    {
        return $this->db->pdo_query_one("select * from discount where discount_code = ?", $discountCode);
    }
}


?>