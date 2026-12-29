<?php

namespace App\Controllers;
use App\Models\ProductModel;
use App\Controllers\BaseController;
use App\Models\AccountDetailsModel;

class ProductController extends BaseController{
    public function show(){
        $accountDetailObj= new AccountDetailsModel();
        $data=$accountDetailObj->ClientName();
        // print_r($data);
        // exit();
        $productObj=new productModel;
        $list= $productObj->ListProduct();
        return view('ProductListView',['products'=>$list,'clientList'=>$data, 'openModel'=>false]);
    }
    
    
    public function Add()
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

        return view('ProductListView', [
            'data'       => $this->request->getPost(),
            'errors'     => $this->validator->getErrors(),
            'products'   => $productObj->ListProduct(),
            'clientList' => $accountDetailObj->ClientName(),
            'openModal'  => true
        ]);
    }

    $data = [
        'name'    => $this->request->getPost('name'),
        'price'   => $this->request->getPost('price'),
        'stock'   => $this->request->getPost('stock'),
        'user_id' => $this->request->getPost('client'),
        'status'  => $this->request->getPost('status')
    ];

    $productObj->insert($data);

    return redirect()->to(base_url('Products'));
}
}