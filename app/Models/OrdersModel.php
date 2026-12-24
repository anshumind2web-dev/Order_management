<?php
namespace App\Models;
use CodeIgniter\Model;

class OrdersModel extends Model{
     protected $table='orders' ;
     protected $allowedField=[
        'account_details_id',
        'status',
        'total_price',
     ];
     public function CountOrders(){
    $data = $this->whereIn('status', [1, 2, 3])->countAllResults();   
    return $data;  
    }
}