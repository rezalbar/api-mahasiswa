<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run()
    {
        // Jemi buatkan data sampel buat Reza nih
        $data = [
            [
                'nama'    => 'Reza Ardiansyah',
                'nim'     => '21000123',
                'jurusan' => 'Teknik Informatika',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama'    => 'Jemi AI',
                'nim'     => '21000456',
                'jurusan' => 'Sistem Informasi',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        // Perintah untuk memasukkan data ke tabel 'mahasiswa'
        $this->db->table('mahasiswa')->insertBatch($data);
    }
}