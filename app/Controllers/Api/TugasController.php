<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class TugasController extends ResourceController
{
    protected $modelName = 'App\Models\TugasModel';
    protected $format    = 'json';

    // GET all tasks
// GET all tasks (dengan filter opsional)
public function index()
{
    $kategori_id = $this->request->getGet('kategori_id');

    $builder = $this->model->select('tugas.*, kategori.nama_kategori')
                           ->join('kategori', 'kategori.id = tugas.kategori_id');

    if ($kategori_id) {
        $builder->where('tugas.kategori_id', $kategori_id);
    }

    $data = $builder->findAll();

    return $this->respond($data);
}

    // GET single task
    public function show($id = null)
    {
        $data = $this->model->find($id);
        if ($data) {
            return $this->respond($data);
        }
        return $this->failNotFound('Data tugas tidak ditemukan.');
    }

    // POST a new task
// POST a new task
public function create()
{
    // Ambil data dari body request sebagai JSON
    $data = $this->request->getJSON();

    $rules = [
        'judul'       => 'required',
        'kategori_id' => 'required|integer'
    ];

    // Validasi data (ubah objek JSON menjadi array untuk validasi)
    if (!$this->validateData((array) $data, $rules)) {
        return $this->fail($this->validator->getErrors());
    }

    // Siapkan data untuk disimpan, akses sebagai property objek
    $saveData = [
        'judul'       => $data->judul,
        'deskripsi'   => $data->deskripsi ?? null, // Gunakan null jika deskripsi tidak ada
        'kategori_id' => $data->kategori_id,
        'status'      => 'Belum Selesai' // Default status
    ];

    $this->model->save($saveData);

    $response = ['status' => 201, 'messages' => ['success' => 'Data tugas berhasil ditambahkan.']];
    return $this->respondCreated($response);
}

   // PUT/PATCH to update a task
public function update($id = null)
{
    // Ambil data dari body request sebagai JSON
    $data = $this->request->getJSON();

    $rules = [
        'judul'  => 'required',
        'status' => 'required',
        'kategori_id' => 'required|integer'
    ];

    // Validasi data (ubah objek JSON menjadi array untuk validasi)
    if (!$this->validateData((array) $data, $rules)) {
        return $this->fail($this->validator->getErrors());
    }

    // Siapkan data untuk diupdate
    $updateData = [
        'judul'     => $data->judul,
        'deskripsi' => $data->deskripsi ?? null,
        'status'    => $data->status,
        'kategori_id' => $data->kategori_id
    ];

    $this->model->update($id, $updateData);

    $response = ['status' => 200, 'messages' => ['success' => 'Data tugas berhasil diperbarui.']];
    return $this->respond($response);
}
    // DELETE a task
    public function delete($id = null)
    {
        if ($this->model->find($id)) {
            $this->model->delete($id);
            $response = ['status' => 200, 'messages' => ['success' => 'Data tugas berhasil dihapus.']];
            return $this->respondDeleted($response);
        }
        return $this->failNotFound('Data tugas tidak ditemukan.');
    }
}