<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\UserModel;

class UserController extends ResourceController
{
    protected $format = 'json';

    public function show($id = null)
    {
        $model = new UserModel();

        $data = $model->find($id);

        if (!$data) {
            return $this->respond([
                'message' => 'User not found'
            ], 404);
        }

        return $this->respond($data);
    }

    public function deductBalance($id = null)
    {
        $model = new UserModel();

        $user = $model->find($id);

        $amount = $this->request->getJSON(true)['amount'] ?? 0;

        if ($user['balance'] < $amount) {
            return $this->respond([
                'message' => 'Saldo tidak cukup',
                'success' => false
            ], 400);
        }

        $model->update($id, [
            'balance' => $user['balance'] - $amount
        ]);

        return $this->respond([
            'message' => 'Saldo berhasil dikurangi',
            'success' => true
        ]);
    }
}