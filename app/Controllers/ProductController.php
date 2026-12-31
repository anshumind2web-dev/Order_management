<?php

namespace App\Controllers;
use App\Models\ProductModel;
use App\Controllers\BaseController;
use App\Models\AccountDetailsModel;

class ProductController extends BaseController {

    public function show() { 
        $page  =$this->request->getGet('page') ?? 1;

        $limit=10;

        $offset =  ($page-1)*$limit;
        
        $filters = [
            'search'    => $this->request->getGet('search') ?? '',
            'client'    => $this->request->getGet('client') ?? '',
            'category'  => $this->request->getGet('category') ?? '',
            'status'    => $this->request->getGet('status') ?? '',
            'limit'     =>$limit,
            'offset'    =>$offset
            ];
            
        $productObj=new productModel;
        $categoryList= $productObj->getCategories();
        $totalProduct=$productObj->countFilteredProduct($filters);

        $totalPage = ceil($totalProduct/$limit);

        $accountDetailObj = new AccountDetailsModel();

        $data=$accountDetailObj->clientName();
            
        $list= $productObj->listProduct($filters);
        
        $pagination = [
            'limit' => $limit,
            'offset' => $offset,
            'totalPage'=> $totalPage,
            'page'=>$page
            ];
            
        return view('ProductListView',['products'=>$list,'clientList'=>$data, 'openModel'=>false,'categoryList'=>$categoryList,'filters'=> $filters,'pagination'=>$pagination]);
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
                'status'   => '',
                'limit'    => 10,
                'offset'   => 0
            ];  
            $totalProduct = $productObj->countFilteredProduct($filters);
            $totalPage = ceil($totalProduct / $filters['limit']);

            $pagination = [
                'limit'     => $filters['limit'],
                'offset'    => $filters['offset'],
                'totalPage' => $totalPage,
                'page'      => 1
            ];

            return view('ProductListView', [
                'data'       => $this->request->getPost(),
                'errors'     => $this->validator->getErrors(),
                'products'   => $productObj->listProduct($filters),
                'clientList' => $accountDetailObj->clientName(),
                'categoryList' => $productObj->getCategories(),
                'filters'    => $filters,
                'openModal'  => true,
                'pagination'   => $pagination,
            ]);
        }

        $data = [
            'name'    => esc( $this->request->getPost('name')),
            'price'   => esc($this->request->getPost('price')),
            'stock'   => esc($this->request->getPost('stock')),
            'user_id' => esc($this->request->getPost('client')),
            'status'  => esc($this->request->getPost('status')),
            'category' => esc($this->request->getPost('category'))
        ];
    
        if($productObj->insertProduct($data)){

            return redirect()->to(base_url('Products'));
        }
    }



    public function delete($id)
    {
        
        $productObj = new ProductModel();
        $productObj->productDelete($id);

        return redirect()->to(base_url('Products'));
    }

    public function ProductUpdate()
    {
        // print_r($_POST);
        // exit;
        $id = $this->request->getPost('id');
        $currentPage=$this->request->getPost('page');
        $productObj=new ProductModel();
       $updateData=[
       'id' => esc($this->request->getPost('id')),
       'name' => esc($this->request->getPost('name')),
       'price' => esc($this->request->getPost('price')),
       'stock' => esc($this->request->getPost('stock')),
       'user_id' => esc($this->request->getPost('client')),
       'category' => esc($this->request->getPost('category')),
       'status' => esc($this->request->getPost('status')),
       ];
        
        if($productObj->updateProduct($id,$updateData)){
            return redirect()->to(base_url('Products?page='.$currentPage));
        }
    }

}