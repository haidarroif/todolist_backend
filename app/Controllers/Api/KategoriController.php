<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class KategoriController extends ResourceController
{
    protected $modelName = 'App\Models\KategoriModel';
    protected $format    = 'json';

    /**
     * GET: /api/kategori
     * Mengambil semua data kategori.
     */
    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    /**
     * POST: /api/kategori
     * Membuat kategori baru dari data JSON.
     */
    public function create()
    {
        // Ambil data dari body request sebagai JSON
        $data = $this->request->getJSON();

        $rules = ['nama_kategori' => 'required'];

        // Validasi data (ubah objek JSON menjadi array untuk validasi)
        if (!$this->validateData((array) $data, $rules)) {
            return $this->fail($this->validator->getErrors());
        }

        // Simpan data ke database
        $this->model->save(['nama_kategori' => $data->nama_kategori]);

        $response = [
            'status'   => 201,
            'messages' => ['success' => 'Data kategori berhasil ditambahkan.']
        ];

        return $this->respondCreated($response);
    }

    /**
     * PUT: /api/kategori/{id}
     * Memperbarui kategori yang ada dari data JSON.
     */
    public function update($id = null)
    {
        // Ambil data dari body request sebagai JSON
        $data = $this->request->getJSON();
        
        $rules = ['nama_kategori' => 'required'];

        // Validasi data (ubah objek JSON menjadi array untuk validasi)
        if (!$this->validateData((array) $data, $rules)) {
            return $this->fail($this->validator->getErrors());
        }
        
        $updateData = ['nama_kategori' => $data->nama_kategori];
        
        if ($this->model->find($id)) {
            $this->model->update($id, $updateData);
            $response = ['status' => 200, 'messages' => ['success' => 'Data kategori berhasil diperbarui.']];
            return $this->respond($response);
        }

        return $this->failNotFound('Data kategori tidak ditemukan.');
    }

    /**
     * DELETE: /api/kategori/{id}
     * Menghapus sebuah kategori.
     */
    public function delete($id = null)
    {
        if ($this->model->find($id)) {
            $this->model->delete($id);
            $response = ['status' => 200, 'messages' => ['success' => 'Data kategori berhasil dihapus.']];
            return $this->respondDeleted($response);
        }
        
        return $this->failNotFound('Data kategori tidak ditemukan.');
    }
}