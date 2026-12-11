<?php
namespace App\Models;


use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table = 'articles';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'title',
        'category_id',
        'author',
        'image',
        'content'
    ];

    public function getArticlesWithCategory()
    {
        return $this->select('articles.*, categories.name AS category_name')
                    ->join('categories', 'categories.id = articles.category_id', 'left')
                    ->orderBy('articles.created_at', 'DESC')
                    ->findAll();
    }
}
