<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\UserDataModel;

class UserMainController extends BaseController{
  public function userList(){
    $model=new UserDataModel();
    $result= $model->displayList();
    return view('listView',['data'=>$result]);
  }
}

?>
