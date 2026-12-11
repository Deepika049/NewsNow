<?php
namespace App\Models;

 use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['name'];

    public function getCategories()
    {
        return $this->orderBy('name', 'ASC')->findAll();
    }
}