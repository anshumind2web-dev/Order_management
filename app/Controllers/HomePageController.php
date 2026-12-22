<?php
namespace App\Controllers;
use App\Controllers\BaseController;
class HomePageController extends BaseController{
    public function Page(){
    return view('HomePageView');
    }
}
?>
