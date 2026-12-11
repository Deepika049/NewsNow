<?php
namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\CategoryModel;

class Admin extends BaseController
{
    private function checkAdmin()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Please login with an admin account.');
        }
        return null;
    }

    public function index()
    {
        if ($response = $this->checkAdmin()) return $response;

        $data['articles'] = (new ArticleModel())->getArticlesWithCategory();
        return view('admin/index', $data);
    }

    public function add()
    {
        if ($response = $this->checkAdmin()) return $response;

        $data['categories'] = (new CategoryModel())->findAll();
        $data['article'] = null;
        return view('admin/form', $data);
    }

    public function save()
    {
        if ($response = $this->checkAdmin()) return $response;

        $rules = [
            'title' => 'required|max_length[255]',
            'author' => 'required|max_length[100]',
            'content' => 'required',
            'category_id' => 'permit_empty|integer'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Please fill all required fields correctly.');
        }

        $imageName = '';
        $image = $this->request->getFile('image');

        if ($image && $image->isValid() && !$image->hasMoved()) {
            if ($image->getSizeByUnit('mb') > 2) {
                return redirect()->back()->withInput()->with('error', 'Image must be 2 MB or smaller.');
            }
            if (!in_array($image->getMimeType(), ['image/jpeg', 'image/png', 'image/webp'])) {
                return redirect()->back()->withInput()->with('error', 'Only JPG, PNG and WEBP images are allowed.');
            }
            $imageName = $image->getRandomName();
            $image->move(FCPATH . 'uploads', $imageName);
        }

        (new ArticleModel())->insert([
            'title' => $this->request->getPost('title'),
            'category_id' => $this->request->getPost('category_id') ?: null,
            'author' => $this->request->getPost('author'),
            'image' => $imageName,
            'content' => $this->request->getPost('content')
        ]);

        return redirect()->to('/admin')->with('success', 'Article added successfully.');
    }

    public function edit($id)
    {
        if ($response = $this->checkAdmin()) return $response;

        $article = (new ArticleModel())->find($id);
        if (!$article) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        return view('admin/form', [
            'article' => $article,
            'categories' => (new CategoryModel())->findAll()
        ]);
    }

    public function update($id)
    {
        if ($response = $this->checkAdmin()) return $response;

        $articleModel = new ArticleModel();
        $article = $articleModel->find($id);
        if (!$article) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $imageName = $article['image'];
        $image = $this->request->getFile('image');

        if ($image && $image->isValid() && !$image->hasMoved()) {
            if ($image->getSizeByUnit('mb') > 2 || !in_array($image->getMimeType(), ['image/jpeg', 'image/png', 'image/webp'])) {
                return redirect()->back()->withInput()->with('error', 'Choose a JPG, PNG or WEBP image up to 2 MB.');
            }
            $imageName = $image->getRandomName();
            $image->move(FCPATH . 'uploads', $imageName);
            if ($article['image'] && file_exists(FCPATH . 'uploads/' . $article['image'])) {
                unlink(FCPATH . 'uploads/' . $article['image']);
            }
        }

        $articleModel->update($id, [
            'title' => $this->request->getPost('title'),
            'category_id' => $this->request->getPost('category_id') ?: null,
            'author' => $this->request->getPost('author'),
            'image' => $imageName,
            'content' => $this->request->getPost('content')
        ]);

        return redirect()->to('/admin')->with('success', 'Article updated successfully.');
    }

    public function delete($id)
    {
        if ($response = $this->checkAdmin()) return $response;

        $model = new ArticleModel();
        $article = $model->find($id);
        if ($article) {
            if ($article['image'] && file_exists(FCPATH . 'uploads/' . $article['image'])) {
                unlink(FCPATH . 'uploads/' . $article['image']);
            }
            $model->delete($id);
        }

        return redirect()->to('/admin')->with('success', 'Article deleted.');
    }
}
