<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class Mahasiswa extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('mahasiswa');
        $query   = $builder->get();
        
        return $this->respond([
            'status'   => 200,
            'messages' => ['success' => 'Data asli dari database'],
            'data'     => $query->getResult()
        ]);
    }
}