<?php

namespace App\Models;
use CodeIgniter\Model;
 class ProductModel extends Model{
    protected $table='product';
    protected $allowedFields=[
        'name',
        'stock',
        'user_id',
        'file_name',
        'price',
        'status',
        'is_deleted'
    ];
    public function countproduct(){
        $count=$this->where('is_deleted',0)->countAllResults();
        return $count;
    }
    public function ListProduct(){
        $data=$this->select('name,stock,user_id,price,file_name,status,is_deleted')->orderBy('user_id','ASC')->get()->getResultArray();
        // print_r($data);
        // exit();
        return $data;
    }
    
 }