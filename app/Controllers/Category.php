<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\CategoryModel;

class Category extends BaseController
{
    public function index()
    {
        $categoryModel = new CategoryModel();
        $articleModel = new ArticleModel();

        $data['categories'] = $categoryModel->findAll();
        $data['articles'] = $articleModel->getArticlesWithCategory();

        return view('category', $data);
    }

    public function show($id)
    {
        $categoryModel = new CategoryModel();
        $articleModel = new ArticleModel();

        $data['categories'] = $categoryModel->findAll();

        $data['articles'] = $articleModel
            ->where('category_id', $id)
            ->findAll();

        return view('category', $data);
    }
}
