<?php

namespace App\Modules\Kesiswaan\Models;

use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $table            = 'siswa';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nis', 'nama_lengkap', 'user_id']; // user_id nullable untuk MVP

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'nis'          => 'required|is_unique[siswa.nis,id,{id}]|numeric|min_length[5]',
        'nama_lengkap' => 'required|min_length[3]|max_length[255]',
    ];
    protected $validationMessages = [
        'nis' => [
            'is_unique' => 'NIS ini sudah terdaftar di sistem.',
            'numeric'   => 'NIS harus berupa angka.'
        ]
    ];
}