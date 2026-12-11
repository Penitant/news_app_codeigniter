<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class Admin extends BaseController
{
    public function index()
    {
        $model = new ArticleModel();
        $data['articles'] = $model->findAll();
        $data['active_id'] = 0;

        return view('layouts/header', $data)
             . view('pages/admin', $data)
             . view('layouts/footer');
    }

    public function form($id = null)
    {
        $model = new ArticleModel();
        $data['article'] = ['title' => '', 'body' => '', 'category_id' => '', 'image' => ''];
        $data['id'] = $id;
        $data['error'] = '';
        $data['active_id'] = 0;

        if ($id) {
            $data['article'] = $model->find($id);
        }

        if ($this->request->getMethod() === 'POST') {
            $title = trim($this->request->getPost('title'));
            $body = trim($this->request->getPost('body'));
            $category = $this->request->getPost('category_id');
            $image = $data['article']['image'];

            $file = $this->request->getFile('image');
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $image = $file->getName();
                $file->move(FCPATH . 'uploads', $image);
            }

            if ($title === '' || $body === '') {
                $data['error'] = 'Title and content are required.';
                $data['article'] = ['title' => $title, 'body' => $body, 'category_id' => $category, 'image' => $image];
            } elseif ($id) {
                $model->update($id, ['title' => $title, 'body' => $body, 'category_id' => $category, 'image' => $image]);
                return redirect()->to('/admin');
            } else {
                $model->insert(['title' => $title, 'body' => $body, 'category_id' => $category, 'image' => $image]);
                return redirect()->to('/admin');
            }
        }

        return view('layouts/header', $data)
             . view('pages/article_form', $data)
             . view('layouts/footer');
    }

    public function delete($id)
    {
        $model = new ArticleModel();
        $model->delete($id);
        return redirect()->to('/admin');
    }
}
