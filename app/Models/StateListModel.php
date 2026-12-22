<?php

namespace App\Models;

use CodeIgniter\Model;

class StateListModel extends Model
{
    protected $table = 'state_list';
    protected $primaryKey = 'id';
    protected $allowedFields = ['state_name'];

    public function getState(){
    return $this->findAll();

    }
}