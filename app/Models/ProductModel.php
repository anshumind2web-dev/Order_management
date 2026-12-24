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
        'status'
    ];
    public function countproduct(){
        $count=$this->where('is_deleted',0)->countAllResults();
        return $count;
    }
 }