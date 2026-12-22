<?php
namespace App\Controllers;
use App\Models\UserDataModel;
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
    $model= new UserDataModel();
    $result=$model->DashboardData($user_id);
    return view('DashboardView',['data'=>$result,'user_type'=>$user_type]);
}
public function logout(){

    session()->destroy();

    return redirect()->to('/');
}
}
?>
