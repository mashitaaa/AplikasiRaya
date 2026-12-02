<?php

namespace App\Controllers\Panel;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class Categories extends BaseController
{
    public function index()
    {
        $cats = model(CategoryModel::class)->select('categories.*, (SELECT COUNT(*) FROM events e WHERE e.category_id = categories.id) AS events')->findAll();

        return view('panel/categories', ['title' => 'Kategori Tiket', 'categories' => $cats]);
    }

    public function save(?int $id = null)
    {
        if (! $this->validate(['name' => 'required|max_length[100]', 'icon' => 'permit_empty|max_length[50]'])) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }
        $data = [
            'name' => $this->request->getPost('name'), 'icon' => $this->request->getPost('icon') ?: 'bi-ticket-perforated',
            'description' => $this->request->getPost('description'), 'slug' => url_title(strtolower((string) $this->request->getPost('name')), '-', true),
        ];
        $id ? model(CategoryModel::class)->update($id, $data) : model(CategoryModel::class)->insert($data);

        return redirect()->to('/panel/categories')->with('success', 'Kategori disimpan.');
    }

    public function delete(int $id)
    {
        if (db_connect()->table('events')->where('category_id', $id)->countAllResults() > 0) {
            return redirect()->back()->with('error', 'Kategori masih dipakai oleh event.');
        }
        model(CategoryModel::class)->delete($id);

        return redirect()->back()->with('success', 'Kategori dihapus.');
    }
}
