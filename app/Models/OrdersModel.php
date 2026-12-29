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
    public function RankingList(){
        

    $result = $this->select('
        ad.id,
        ad.firstName,
        ad.is_deleted AS status,
        COUNT(DISTINCT o.id) AS total_orders,
        COUNT(DISTINCT p.id) AS total_products,
        SUM(od.quantity) AS total_quantity,
        SUM(DISTINCT o.total_price) AS total_sales
    ')
    ->from('orders as o')
    ->join('account_details AS ad', 'ad.id = o.account_details_id')
    ->join('order_detail AS od', 'o.id = od.order_id')
    ->join('product AS p', 'p.user_id = ad.id')
    
    ->groupBy('ad.id')
    ->orderBy('total_sales', 'DESC')
    ->limit(5)
    ->get()
    ->getResultArray();
        return $result;
    // print_r($result);
    // exit;

        }











































































































































}