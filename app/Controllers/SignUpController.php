<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\UserDataModel;

class SignUpController extends BaseController{
    public Function form(){
        if (session()->has('user_id')) {
        return redirect()->to('/dashboard');
    }

        return view('SignUpView');
    }
    public Function Submit(){

    // print_r($_POST);
        $firstName=htmlspecialchars( $this->request->getPost('firstName'));
        $lastName=htmlspecialchars( $this->request->getPost('lastName'));
        $dateOfBirth=htmlspecialchars($this->request->getPost('dateOfBirth'));
        $email=htmlspecialchars($this->request->getPost('email'));
        $phoneNumber=htmlspecialchars($this->request->getPost('phoneNumber'));
        $password=hash('sha256',$this->request->getpost('password'));
        $userType=htmlspecialchars($this->request->getPost('usertype'));
        // echo $firstName,$lastName,$dateOfBirth,$email,$phoneNUmber,$password."\n".$userType;
        $data=[
            'firstName'=>$firstName,
            'lastName'=>$lastName,
            'dateOfBirth'=>$dateOfBirth,
            'email'=>$email,
            'phoneNumber'=>$phoneNumber,
            'User_password'=>$password,
            'userType'=>$userType

        ]; 

    $rules = [
        'firstName'   => 'required|max_length[128]',
        'lastName'    => 'required|max_length[128]',
        'dateOfBirth'=> 'required',
        'email'      => 'required|valid_email|is_unique[user_data.email]',
        'phoneNumber'=>'required|numeric|exact_length[10]',
        'password'    => 'required|min_length[8]|max_length[255]',
        'usertype' => 'required'
    ];
    

    if (!$this->validate($rules)) {

        return view('SignUpView', [
            'data'=>$data,
            'errors' => $this->validator->getErrors()
        ]);
    }

//     // Validation successful: update database
    $model= new UserDataModel();
        $model->insertData($data);
        return redirect('login');

    }



        // print_r($data);
       
}
?>
