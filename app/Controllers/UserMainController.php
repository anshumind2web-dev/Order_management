<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\UserDataModel;

class UserMainController extends BaseController{
  public function UserList(){
    $model=new UserDataModel();
    $result= $model->DisplayList();
    return view('listView',['data'=>$result]);
  }
}

?>
