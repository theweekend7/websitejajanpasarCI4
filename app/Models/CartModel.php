<?php
namespace App\Models;
use CodeIgniter\Model;
class CartModel extends Model
{
    protected $table      = 'cart';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'product_id', 'quantity'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getCartWithProducts(int $userId)
    {
        return $this->db->table('cart c')
            ->select('c.*, p.name, p.price, p.image, p.stock, p.slug, p.expired_date, p.is_active')
            ->join('products p', 'p.id = c.product_id')
            ->where('c.user_id', $userId)
            ->where('p.is_active', 1)
            ->get()->getResultArray();
    }

    public function getCartCount(int $userId): int
    {
        return $this->db->table('cart')
            ->where('user_id', $userId)
            ->countAllResults();
    }

    public function getCartTotal(int $userId): float
    {
        $result = $this->db->table('cart c')
            ->select('SUM(c.quantity * p.price) as total')
            ->join('products p', 'p.id = c.product_id')
            ->where('c.user_id', $userId)
            ->get()->getRowArray();
        return (float)($result['total'] ?? 0);
    }

    public function addOrUpdate(int $userId, int $productId, int $quantity)
    {
        $existing = $this->where('user_id', $userId)->where('product_id', $productId)->first();
        if ($existing) {
            return $this->update($existing['id'], ['quantity' => $existing['quantity'] + $quantity]);
        }
        return $this->insert(['user_id' => $userId, 'product_id' => $productId, 'quantity' => $quantity]);
    }

    public function clearCart(int $userId)
    {
        return $this->where('user_id', $userId)->delete();
    }
}
