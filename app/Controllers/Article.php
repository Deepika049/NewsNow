<?php
namespace App\Controllers;

use App\Models\ArticleModel;

class Article extends BaseController
{
    public function show($id)
    {
        $article = (new ArticleModel())->getOneWithCategory($id);

        if (!$article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('article', ['article' => $article]);
    }
}
