<?php
namespace App\Controllers;
use App\Controllers\BaseController;
class HomePageController extends BaseController{
    public function page(){
    return view('HomePageView');
    }
}
?>
