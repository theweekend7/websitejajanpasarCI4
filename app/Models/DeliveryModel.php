<?php

namespace App\Models;

use CodeIgniter\Model;

class DeliveryModel extends Model
{
    protected $table      = 'deliveries';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'order_id','courier_name','tracking_number','status',
        'confirmed_by','confirmed_at','notes'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getDeliveriesWithOrder($status = null)
    {
        $builder = $this->db->table('deliveries d')
            ->select('d.*, o.order_code, o.delivery_schedule, o.delivery_address, o.grand_total, o.payment_status, u.name as customer_name, u.phone as customer_phone')
            ->join('orders o', 'o.id = d.order_id')
            ->join('users u', 'u.id = o.user_id')
            ->orderBy('d.created_at', 'DESC');

        if ($status) $builder->where('d.status', $status);
        return $builder->get()->getResultArray();
    }

    public function getPendingCount(): int
    {
        return $this->where('status', 'pending')->countAllResults();
    }

    public function getProcessingCount(): int
    {
        return $this->where('status', 'processing')->countAllResults();
    }
}
