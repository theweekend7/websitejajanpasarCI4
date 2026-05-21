<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table      = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'category_id','name','slug','description','price','stock',
        'weight','image','expired_date','is_featured','is_active'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getWithCategory($id = null)
    {
        $builder = $this->db->table('products p')
            ->select('p.*, c.name as category_name, c.slug as category_slug')
            ->join('categories c', 'c.id = p.category_id', 'left');

        if ($id !== null) {
            return $builder->where('p.id', $id)->get()->getRowArray();
        }
        return $builder->orderBy('p.created_at', 'DESC')->get()->getResultArray();
    }

    public function getActiveProducts($categoryId = null, $limit = null, $offset = null)
    {
        $builder = $this->db->table('products p')
            ->select('p.*, c.name as category_name')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->where('p.is_active', 1);

        if ($categoryId) {
            $builder->where('p.category_id', $categoryId);
        }

        $builder->orderBy('p.is_featured', 'DESC')->orderBy('p.created_at', 'DESC');

        if ($limit) $builder->limit($limit, $offset ?? 0);

        return $builder->get()->getResultArray();
    }

    public function getBySlug(string $slug)
    {
        return $this->db->table('products p')
            ->select('p.*, c.name as category_name')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->where('p.slug', $slug)
            ->where('p.is_active', 1)
            ->get()->getRowArray();
    }

    public function getFeatured(int $limit = 6)
    {
        return $this->db->table('products p')
            ->select('p.*, c.name as category_name')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->where('p.is_active', 1)
            ->where('p.is_featured', 1)
            ->orderBy('p.created_at', 'DESC')
            ->limit($limit)
            ->get()->getResultArray();
    }

    public function searchProducts(string $keyword)
    {
        return $this->db->table('products p')
            ->select('p.*, c.name as category_name')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->where('p.is_active', 1)
            ->groupStart()
                ->like('p.name', $keyword)
                ->orLike('p.description', $keyword)
                ->orLike('c.name', $keyword)
            ->groupEnd()
            ->orderBy('p.is_featured', 'DESC')
            ->get()->getResultArray();
    }

    public function getTotalProducts()
    {
        return $this->where('is_active', 1)->countAllResults();
    }

    public function getExpiringSoon(int $days = 30)
    {
        return $this->where('is_active', 1)
            ->where('expired_date <=', date('Y-m-d', strtotime("+{$days} days")))
            ->where('expired_date >=', date('Y-m-d'))
            ->findAll();
    }

    public function generateSlug(string $name): string
    {
        $slug = strtolower(preg_replace('/[^a-zA-Z0-9\s-]/', '', $name));
        $slug = preg_replace('/\s+/', '-', trim($slug));
        $base  = $slug;
        $count = 1;
        while ($this->where('slug', $slug)->first()) {
            $slug = $base . '-' . $count++;
        }
        return $slug;
    }
}