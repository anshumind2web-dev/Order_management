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
        'category',
        'is_deleted'
    ];
    public function countproduct(){
        $count=$this->where('is_deleted',0)->countAllResults();
        return $count;
    }


    public function ListProduct($filters)
{
    $builder = $this->select('id,name, stock, user_id, price, category, file_name, status, is_deleted')
                    ->where('is_deleted', 0);

    if (!empty($filters['client']??'')) {
        $builder->where('user_id', $filters['client']);
    }
    if (!empty($filters['search']??'')) {
        $builder->like('name', $filters['search']);
    }
    if (!empty($filters['category']??'')) {
        $builder->where('category', $filters['category']);
    }

    if (($filters['status']??'') !== '') {
        $builder->where('status', $filters['status']);
    }
     if (!empty($filters['id']??'')) {
        $builder->where('id', $filters['id']);
    }

    $builder->orderBy('user_id', 'ASC');

    return $builder->findAll();
}


    public function getCategories()
    {
        $data= $this->select('category')
                ->distinct()
                ->where('is_deleted', 0)
                ->orderBy('category', 'ASC')
                ->findAll();
        // print_r($data);
        // exit;
        return $data;
    }
    public function productDelete($id){
        return $this->update($id, ['is_deleted' => 1]);        
    }
    
    
 }