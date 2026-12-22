<?php
namespace Apps\Controllers;
use Apps\Controllers\BaseControllers;
use Apps\Models\StoreDataModel;

class ListStoresController extends BaseController{
    public function list(){
        $model=new StoreDataModel();
        $data=$model->showList();
        return view('ListStoresView',['list'=>$data]);
    }
}