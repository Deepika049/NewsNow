<?php
namespace App\Controllers;

use App\Models\ArticleModel;

class Search extends BaseController
{
    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));
        $articleModel = new ArticleModel();

        $data['keyword'] = $keyword;
        $data['articles'] = [];

        if ($keyword !== '') {
            $data['articles'] = $articleModel
                ->groupStart()
                    ->like('title', $keyword)
                    ->orLike('content', $keyword)
                    ->orLike('author', $keyword)
                ->groupEnd()
                ->orderBy('created_at', 'DESC')
                ->findAll();
        }

        return view('search', $data);
    }
}
