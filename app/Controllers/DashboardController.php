<?php
namespace App\Controllers;
use App\Models\AccountDetailsModel;
use App\Models\ProductModel;
use App\Controllers\BaseController;

class DashboardController extends BaseController{
    

public function Dashboard(){
    $session=session();
    if (!$session->has('user_id')) {
        return redirect()->to('/login');
    }
    // print_r($session->get());
    $user_id=$session->get('user_id');
    $user_type=$session->get('user_type');
    $is_deleted=$session->get('is_deleted');
    $model= new AccountDetailsModel();
    $result=$model->DashboardData($user_id);
    $productModel= new ProductModel();
    $count= $productModel->countProduct($user_id);
    // print($count);
    // exit();
    if ($user_type==1){//client
    return view('ClientDashboardView',['data'=>$result,'user_type'=>$user_type,'count'=>$count]);}
    elseif($user_type==2){//admin
        return view('ClientDashboardView',['data'=>$result,'user_type'=>$user_type,'count'=>$count]);
    }
}
public function logout(){

    session()->destroy();

    return redirect()->to('/');
}
}
?>
