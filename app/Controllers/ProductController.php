<?php

namespace App\Controllers;
use App\Models\ProductModel;
use App\Controllers\BaseController;
use App\Models\AccountDetailsModel;

class ProductController extends BaseController{
    public function show(){
        $filters = [
        'search'    => $this->request->getGet('search') ?? '',
        'client'    => $this->request->getGet('client') ?? '',
        'category'  => $this->request->getGet('category') ?? '',
        'status'    => $this->request->getGet('status') ?? '',
        'page'      =>$this->request->getGet('page')??1,
    ];
    $limit=10;
        $accountDetailObj= new AccountDetailsModel();
        $data=$accountDetailObj->clientName();
        // print_r($data);
        // exit();
        $productObj=new productModel;
        $categoryList= $productObj->getCategories();
        // print_r($categoryList);
        // exit;
        $list= $productObj->listProduct($filters);
       
        return view('ProductListView',['products'=>$list,'clientList'=>$data, 'openModel'=>false,'categoryList'=>$categoryList,'filters'=> $filters]);
    }
    
    
    public function add()
{
    $rules = [
        'name'    => 'required|max_length[128]',
        'price'   => 'required|numeric|greater_than[0]',
        'stock'   => 'required|integer|greater_than[0]',
        'client'  => 'required|integer|greater_than[0]',
        'status'  => 'required|in_list[0,1]',
    ];

    $accountDetailObj = new AccountDetailsModel();
    $productObj = new ProductModel();

    if (!$this->validate($rules)) {

    $filters = [
        'search'   => '',
        'client'   => '',
        'category' => '',
        'status'   => ''
    ];

    return view('ProductListView', [
        'data'       => $this->request->getPost(),
        'errors'     => $this->validator->getErrors(),
        'products'   => $productObj->listProduct($filters),
        'clientList' => $accountDetailObj->clientName(),
        'categoryList' => $productObj->getCategories(),
        'filters'    => $filters,
        'openModal'  => true
    ]);
}

    $data = [
        'name'    => $this->request->getPost('name'),
        'price'   => $this->request->getPost('price'),
        'stock'   => $this->request->getPost('stock'),
        'user_id' => $this->request->getPost('client'),
        'status'  => $this->request->getPost('status'),
        'category' => $this->request->getPost('category')
    ];
   
    $productObj->insert($data);

    return redirect()->to(base_url('Products'));
}
public function delete($id)
{
    
    $productObj = new ProductModel();
    $productObj->productDelete($id);

    return redirect()->to(base_url('Products'));
}
//unnecessary function 
public function edit($id)
{
    $productObj = new ProductModel();

    $product = $productObj->listProduct(['id' => $id]);

    // print_r($product);
    // exit;
    return $product;
}
public function ProductUpdtate()
{

}
}