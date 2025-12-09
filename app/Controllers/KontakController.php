<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KontakModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class KontakController extends ResourceController
{
    protected $modelName = KontakModel::class;
    protected $format    = 'json';

    // GET /api/kontak
    public function index()
    {
        $data = $this->model->findAll();
        return $this->respond($data);
    }

    // GET /api/kontak/{id}
    public function show($id = null)
    {
        $data = $this->model->find($id);
        if (!$data) {
            return $this->failNotFound("Kontak dengan ID $id tidak ditemukan");
        }
        return $this->respond($data);
    }

    // POST /api/kontak
    public function create()
    {
        $data = $this->request->getJSON(true);
        if ($this->model->insert($data)) {
            return $this->respondCreated([
                'status'  => 'success',
                'message' => 'Kontak berhasil dibuat',
                'data'    => $data
            ]);
        }
        return $this->fail('Gagal menambahkan kontak');
    }

    // PUT /api/kontak/{id}
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        if ($this->model->update($id, $data)) {
            return $this->respond([
                'status'  => 'success',
                'message' => 'kontak berhasil diperbarui',
                'data'    => $data
            ]);
        }
        return $this->fail('Gagal memperbarui kontak');
    }

    // DELETE /api/kontak/{id}
    public function delete($id = null)
    {
        $kontak = $this->model->find($id);
        if (!$kontak) {
            return $this->failNotFound("kontak dengan ID $id tidak ditemukan");
        }

        $this->model->delete($id);
        return $this->respondDeleted([
            'status'  => 'success',
            'message' => "kontak dengan ID $id berhasil dihapus"
        ]);
    }
}
