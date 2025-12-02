<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\RESTful\ResourceController;

class AuthController extends ResourceController
{
    protected $modelName = UserModel::class;
    protected $format    = 'json';

    // Tes koneksi API
    public function index()
    {
        return $this->respond(['status' => 'API Auth aktif']);
    }

    // REGISTER
    public function register()
    {
        $data = $this->request->getJSON(true);

        if (empty($data['email']) || empty($data['password'])) {
            return $this->fail(['error' => 'Email dan password wajib diisi']);
        }

        // Cek apakah email sudah ada
        if ($this->model->where('email', $data['email'])->first()) {
            return $this->fail(['error' => 'Email sudah terdaftar']);
        }

        // Hash password
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['role'] = 'user';

        if ($this->model->insert($data)) {
            return $this->respondCreated([
                'status' => 'success',
                'message' => 'User berhasil didaftarkan',
                'data' => ['email' => $data['email']]
            ]);
        }

        return $this->fail('Gagal membuat user');
    }

    // LOGIN
    public function login()
    {
        $data = $this->request->getJSON(true);
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';

        // Cek user
        $user = $this->model->where('email', $email)->first();

        if (!$user) {
            return $this->fail(['error' => 'Email tidak ditemukan']);
        }

        // Verifikasi password
        if (!password_verify($password, $user['password'])) {
            return $this->fail(['error' => 'Password salah']);
        }

        // Sukses login
        return $this->respond([
            'status' => 'success',
            'message' => 'Login berhasil',
            'user' => [
                'id' => $user['id'],
                'email' => $user['email'],
                'role' => $user['role']
            ]
        ]);
    }

    // LOGOUT
    public function logout()
    {
        return $this->respond(['status' => 'success', 'message' => 'Logout berhasil']);
    }
}
