<?php

namespace App\Controllers;

use App\Models\SertifikasiModel;
use CodeIgniter\RESTful\ResourceController;

class SertifikasiController extends ResourceController
{
    protected $modelName = SertifikasiModel::class;
    protected $format    = 'json';

    // GET /Sertifikasi
    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    // GET /Sertifikasi/{id}
    public function show($id = null)
    {
        $data = $this->model->find($id);
        if (!$data) {
            return $this->failNotFound("Sertifikasi dengan ID $id tidak ditemukan");
        }
        return $this->respond($data);
    }

    // POST /Sertifikasi
    public function create()
    {
        $rules = [
            'nama' => 'required',
            'deskripsi' => 'required'
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $this->model->insert($this->request->getPost());
        return $this->respondCreated(['message' => 'Sertifikasi berhasil ditambahkan']);
    }

    // PUT /Sertifikasi/{id}
    public function update($id = null)
    {
        $data = $this->request->getRawInput();

        if (!$this->model->find($id)) {
            return $this->failNotFound("Sertifikasi dengan ID $id tidak ditemukan");
        }

        $this->model->update($id, $data);

        return $this->respond([
            'message' => 'Sertifikasi berhasil diperbarui'
        ]);
    }

    // DELETE /Sertifikasi/{id}
    public function delete($id = null)
    {
        if (!$this->model->find($id)) {
            return $this->failNotFound("Sertifikasi dengan ID $id tidak ditemukan");
        }

        $this->model->delete($id);

        return $this->respondDeleted([
            'message' => 'Sertifikasi berhasil dihapus'
        ]);
    }
}
