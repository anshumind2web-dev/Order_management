<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\UserDataModel;
use App\Models\StateListModel;

class SignUpController extends BaseController{
    public Function form(){
        if (session()->has('user_id')) {
        return redirect()->to('/dashboard');
    }
        $stateModel = new StateListModel();
        $list['states'] = $stateModel->getState();
        
        return view('SignUpView', ['list'=>$list['states']]);
        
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
        $city        = htmlspecialchars($this->request->getPost('city'));
        $landmark    = htmlspecialchars($this->request->getPost('landmark'));
        $houseNumber = htmlspecialchars($this->request->getPost('houseNumber'));
        $state       = htmlspecialchars($this->request->getPost('state'));
        $country     = htmlspecialchars($this->request->getPost('country'));
        $pincode     = htmlspecialchars($this->request->getPost('pincode'));
        // echo $firstName,$lastName,$dateOfBirth,$email,$phoneNUmber,$password."\n".$userType;
        $data=[
            'firstName'=>$firstName,
            'lastName'=>$lastName,
            'dateOfBirth'=>$dateOfBirth,
            'email'=>$email,
            'phoneNumber'=>$phoneNumber,
            'User_password'=>$password,
            'userType'=>$userType,
            'city'=>$city,
            'landmark'=>$landmark,
            'houseNumber'=>$houseNumber,
            'state'=>$state,
            'country'=>$country,
            'pincode'=>$pincode
            

        ]; 

    $rules = [
        'firstName'   => 'required|max_length[128]',
        'lastName'    => 'required|max_length[128]',
        'dateOfBirth'=> 'required',
        'email'      => 'required|valid_email|is_unique[user_data.email]',
        'phoneNumber'=>'required|numeric|exact_length[10]',
        'password'    => 'required|min_length[8]|max_length[255]',
        'usertype' => 'required',
        'houseNumber' => 'required|max_length[20]',
        'landmark'    => 'max_length[100]',
        'city'        => 'required|max_length[50]',
        'state'       => 'required|max_length[50]',
        'country'     => 'required|max_length[50]',
        'pincode'     => 'required|numeric|exact_length[6]',

    ];
    
    


    if (!$this->validate($rules)) {

      $stateModel = new StateListModel();

        return view('SignUpView', [
            'data'=>$data,
            'errors' => $this->validator->getErrors(),
            'list'   => $stateModel->getState()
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
