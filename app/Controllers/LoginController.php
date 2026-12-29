<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\AccountDetailsModel;

class LoginController extends BaseController{
    public function Form(){
        if (session()->has('user_id')) {
        return redirect()->to('/Dashboard');
    }
        return view('LoginView');
    }


    public function Login(){
    // $rules = [
    //     'firstName'   => 'required|max_length[128]',
    //     'lastName'    => 'required|max_length[128]',
    //     'phoneNumber' => 'required|max_length[10]',
    //     'gender'      => 'required',
    //     'address'     => 'required',
    //     'dateOfBirth' => 'required' 
    //     ];
     $email=$_POST['email'];
     $password=hash('sha256',$_POST['password']);
    $model= new AccountDetailsModel();
    $user=$model->LoginVerify($email,$password);
    // print_r($user);
    // exit;
    if($user){
        $session=session();
        $session->set([
            'user_id'=>$user['id'],
            'user_type'=>$user['userType'],
            'is_deleted'=>$user['is_deleted']

         
        ]);
        //   print_r(session()->get());
        return redirect('Dashboard');
    }else 
    return view('LoginView',['errors'=>'Invalid Credentials']);
    }
}

?>