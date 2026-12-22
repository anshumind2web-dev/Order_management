<?php
namespace App\Models;
use CodeIgniter\Model;
class UserDataModel extends Model{
    protected $table="user_data";  
    protected $allowedFields=[
    'firstName',
    'lastName',
    'email',
    'User_password',
    'dateOfBirth',
    'userType',
    'phoneNumber'
    ];


        
    public function DisplayList(){
        $sql=$this->db->table('user_data')->select()->get()->getResultArray();
        return $sql;
    }

    public function InsertData($arr){
     
        $sql=$this->insert($arr);
    }
    public function LoginVerify($email,$password){
        $sql=$this->db->table('user_data')->select()->where('email',$email)->get()->getRowArray();
        if(!empty($sql)){
            if($sql['User_password']==$password){
            return $sql;}
            else {
            return false;
        }
        }
    }
    public function DashboardData($user_id){
        $sql=$this->db->table('user_data')->select()->where('id',$user_id)->get()->getRowArray();
        return $sql;
        // print_r($sql);
        // exit;
    }
}
?>      