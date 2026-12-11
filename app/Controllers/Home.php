<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class Home extends BaseController
{
    public function index()
    {
        $model = new ArticleModel();

        $data['featured'] = $model->find(1);
        $data['articles'] = $model->where('id !=', 1)->findAll();
        $data['active_id'] = 0;

        return view('layouts/header', $data)
             . view('partials/categories', $data)
             . view('pages/home', $data)
             . view('layouts/footer');
    }

    public function category($id)
    {
        $model = new ArticleModel();

        $data['articles'] = $model->where('category_id', $id)->findAll();
        $data['active_id'] = $id;

        return view('layouts/header', $data)
             . view('partials/categories', $data)
             . view('pages/category', $data)
             . view('layouts/footer');
    }

    public function article($id)
    {
        $model = new ArticleModel();
        $data['article'] = $model->find($id);

        if (!$data['article']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data['active_id'] = 0;

        return view('layouts/header', $data)
             . view('pages/article', $data)
             . view('layouts/footer');
    }

    public function search()
    {
        $q = $this->request->getGet('q');
        $model = new ArticleModel();

        $data['articles'] = $model->like('title', $q)->findAll();
        $data['q'] = $q;
        $data['active_id'] = 0;

        return view('layouts/header', $data)
             . view('pages/search', $data)
             . view('layouts/footer');
    }
}
