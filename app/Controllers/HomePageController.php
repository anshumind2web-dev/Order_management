<?php
namespace App\Controllers;
use App\Controllers\BaseController;
class HomePageController extends BaseController{
    public function page(){
        if (session()->has('user_id')) {
        return redirect()->to('/dashboard');
    }
        return view('homePageView');
    }
}
?>
