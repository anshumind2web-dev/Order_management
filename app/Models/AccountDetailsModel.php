<?php
namespace App\Models;
use CodeIgniter\Model;
class AccountDetailsModel extends Model{
    protected $table="account_details";  
    protected $allowedFields=[
    'firstName',
    'lastName',
    'email',
    'User_password',
    'dateOfBirth',
    'userType',
    'phoneNumber',
    'house_number',
    'landmark',
    'city',
    'state',
    'pincode'
    ];



// SELECT
//     o.id AS order_id,
//     ad.firstName,
//     o.total_price,
//     count(p.user_id) as product_id,
//     count(o.id) as orders,
//     ad.is_deleted as status,
//     SUM(od.quantity) AS total_quantity
// FROM orders AS o
// JOIN account_details AS ad
//     ON ad.id = o.account_details_id
// JOIN order_detail AS od
//     ON o.id = od.order_id
// join product as p 
// 	on p.user_id=ad.id
// GROUP BY
//     o.id,
//     ad.firstName,
//     o.total_price
// ORDER BY o.total_price DESC
// LIMIT 5;
        
    public function DisplayList(){
        $sql=$this->db->table('account_details')->select()->get()->getResultArray();
        return $sql;
    }

    public function InsertData($arr){
     
        $sql=$this->insert($arr);
    }
    public function LoginVerify($email,$password){
        $sql=$this->db->table('account_details')->select()->where('email',$email)->get()->getRowArray();
        if(!empty($sql)){
            if($sql['User_password']==$password){
            return $sql;}
            else {
            return false;
        }
        }
    }
    public function DashboardData($user_id){
        $sql=$this->db->table('account_details')->select()->where('id',$user_id)->get()->getRowArray();
        return $sql;
        // print_r($sql);
        // exit;
    }
    public function ClientName(){
        $data=$this->select('id,firstName')->get()->getResultArray();
        return $data;
    }
}
?>      