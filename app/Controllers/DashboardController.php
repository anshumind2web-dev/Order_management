<?php
namespace App\Controllers;
use App\Models\AccountDetailsModel;
use App\Models\ProductModel;
use App\Models\OrdersModel;
use App\Controllers\BaseController;

class DashboardController extends BaseController{
    

public function Dashboard(){
    $session=session();
    if (!$session->has('user_id')) {
        return redirect()->to('/Login');
    }
    // print_r($session->get());
    $user_id=$session->get('user_id');
    $user_type=$session->get('user_type');
    $is_deleted=$session->get('is_deleted');
    $accModel= new AccountDetailsModel();
    $result=$accModel->DashboardData($user_id);
    $productModel= new ProductModel();
    $Allcount= $productModel->countProduct();
    $orderModel= new OrdersModel();
    $orderCount= $orderModel->CountOrders();
    $rankList= $orderModel->RankingList();
//    print_r($rankList);
//    exit;
    // print($count);
    // exit();
    if ($user_type==1){//client
    return view('ClientDashboardView',['data'=>$result,'user_type'=>$user_type,'count'=>$count]);}
    elseif($user_type==2){//admin
        return view('AdminDashboardView',['data'=>$result,'user_type'=>$user_type,'count'=>$Allcount,'orderCount'=>$orderCount,'rank'=>$rankList]);
    }
}
public function logout(){

    session()->destroy();

    return redirect()->to('/');
}
}
?>
