<?php
namespace Apps\Models;
use CodeIgniter\Model;
class StoreDataModel extends Models{
    protected $table='store_data';
    protected $allowedFields=[
        'name',
        'client_id',
        'country',
        'domain'
    ];
    public function showList(){
        
    }
}