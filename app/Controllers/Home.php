<?php
namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\CategoryModel;

class Home extends BaseController
{
    public function index()
    {
        $articleModel = new ArticleModel();
        $categoryModel = new CategoryModel();

        $data['articles'] = $articleModel->getArticlesWithCategory();
        $data['categories'] = $categoryModel->findAll();

        return view('home', $data);
    }
}
