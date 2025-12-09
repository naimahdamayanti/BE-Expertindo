<?php

namespace App\Controllers;

use App\Models\PublicModel;
use CodeIgniter\RESTful\ResourceController;


class PublicController extends ResourceController
{
    protected $modelName = PublicModel::class;
    protected $format    = 'json';
    

    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    public function show($id = null)
    {
        $data = $this->model->find($id);
        if (!$data) {
            return $this->failNotFound("Public Training dengan ID $id tidak ditemukan");
        }
        return $this->respond($data);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        if ($this->model->insert($data)) {
            return $this->respondCreated([
                'status'  => 'success',
                'message' => 'Public Training berhasil dibuat',
                'data'    => $data
            ]);
        }
        return $this->fail('Gagal menambahkan public training');
    }

    public function update($id = null)
    {
        $data = $this->request->getRawInput();

        if (!$this->model->find($id)) {
            return $this->failNotFound("Public Training dengan ID $id tidak ditemukan");
        }

        $this->model->update($id, $data);

        return $this->respond([
            'message' => 'Public Training berhasil diperbarui'
        ]);
    }

    public function delete($id = null)
    {
        if (!$this->model->find($id)) {
            return $this->failNotFound("Public Training dengan ID $id tidak ditemukan");
        }

        $this->model->delete($id);

        return $this->respondDeleted([
            'message' => 'Public Training berhasil dihapus'
        ]);
    }
}

