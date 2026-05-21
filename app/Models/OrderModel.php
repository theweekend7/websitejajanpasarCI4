<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table      = 'orders';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'order_code','user_id','total_amount','shipping_cost','grand_total',
        'payment_bank','payment_account','payment_proof','payment_status',
        'delivery_schedule','delivery_address','delivery_notes','status','wa_confirmed'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getOrdersWithUser($userId = null)
    {
        $builder = $this->db->table('orders o')
            ->select('o.*, u.name as customer_name, u.email, u.phone')
            ->join('users u', 'u.id = o.user_id', 'left')
            ->orderBy('o.created_at', 'DESC');

        if ($userId) $builder->where('o.user_id', $userId);
        return $builder->get()->getResultArray();
    }

    public function getOrderDetail(int $orderId, int $userId = null)
    {
        $builder = $this->db->table('orders o')
            ->select('o.*, u.name as customer_name, u.email, u.phone, u.address')
            ->join('users u', 'u.id = o.user_id', 'left')
            ->where('o.id', $orderId);

        if ($userId) $builder->where('o.user_id', $userId);
        return $builder->get()->getRowArray();
    }

    public function getOrderItems(int $orderId)
    {
        return $this->db->table('order_items oi')
            ->select('oi.*, p.name, p.image, p.slug')
            ->join('products p', 'p.id = oi.product_id', 'left')
            ->where('oi.order_id', $orderId)
            ->get()->getResultArray();
    }

    public function generateOrderCode(): string
    {
        $prefix = 'FC-' . date('Ymd') . '-';
        $last   = $this->db->table('orders')
            ->like('order_code', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get()->getRowArray();

        if ($last) {
            $num = (int)substr($last['order_code'], -4) + 1;
        } else {
            $num = 1;
        }
        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    public function getTotalRevenue(): float
    {
        $result = $this->db->table('orders')
            ->select('SUM(grand_total) as total')
            ->where('payment_status', 'confirmed')
            ->get()->getRowArray();
        return (float)($result['total'] ?? 0);
    }

    public function getMonthlyRevenue(int $months = 6): array
    {
        $results = $this->db->query("
            SELECT DATE_FORMAT(created_at, '%Y-%m') as month,
                   SUM(grand_total) as revenue,
                   COUNT(*) as orders
            FROM orders
            WHERE payment_status = 'confirmed'
              AND created_at >= DATE_SUB(NOW(), INTERVAL {$months} MONTH)
            GROUP BY DATE_FORMAT(created_at, '%Y-%m')
            ORDER BY month ASC
        ")->getResultArray();
        return $results;
    }

    public function getTopProducts(int $limit = 5): array
    {
        return $this->db->query("
            SELECT p.name, p.image, SUM(oi.quantity) as total_sold, SUM(oi.subtotal) as revenue
            FROM order_items oi
            JOIN products p ON p.id = oi.product_id
            JOIN orders o ON o.id = oi.order_id
            WHERE o.payment_status = 'confirmed'
            GROUP BY oi.product_id
            ORDER BY total_sold DESC
            LIMIT {$limit}
        ")->getResultArray();
    }

    public function getStatusCounts(): array
    {
        $results = $this->db->query("
            SELECT status, COUNT(*) as count FROM orders GROUP BY status
        ")->getResultArray();
        $counts = [];
        foreach ($results as $r) $counts[$r['status']] = $r['count'];
        return $counts;
    }
}
