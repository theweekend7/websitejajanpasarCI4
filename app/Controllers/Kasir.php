<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\DeliveryModel;
use App\Models\ProductModel;

class Kasir extends BaseController
{
    protected OrderModel    $orderModel;
    protected DeliveryModel $deliveryModel;
    protected ProductModel  $productModel;
    protected int           $userId;

    public function __construct()
    {
        $this->orderModel    = new OrderModel();
        $this->deliveryModel = new DeliveryModel();
        $this->productModel  = new ProductModel();
        $this->userId        = (int) session()->get('user_id');
    }

    public function dashboard()
    {
        $db = \Config\Database::connect();

        // Today's stats
        $todayRevenue = $db->query("
            SELECT COALESCE(SUM(grand_total), 0) as total
            FROM orders
            WHERE payment_status = 'confirmed'
              AND DATE(created_at) = CURDATE()
        ")->getRowArray()['total'] ?? 0;

        $todayOrders = $db->query("
            SELECT COUNT(*) as count FROM orders WHERE DATE(created_at) = CURDATE()
        ")->getRowArray()['count'] ?? 0;

        $data = [
            'title'           => 'Dashboard Kasir',
            'totalRevenue'    => $this->orderModel->getTotalRevenue(),
            'todayRevenue'    => $todayRevenue,
            'todayOrders'     => $todayOrders,
            'pendingDelivery' => $this->deliveryModel->getPendingCount(),
            'processingDelivery' => $this->deliveryModel->getProcessingCount(),
            'orderCounts'     => $this->orderModel->getStatusCounts(),
            'recentOrders'    => array_slice($this->orderModel->getOrdersWithUser(), 0, 8),
            'topProducts'     => $this->orderModel->getTopProducts(5),
            'monthlyRevenue'  => $this->orderModel->getMonthlyRevenue(6),
        ];
        return view('kasir/dashboard', $data);
    }

    public function deliveries()
    {
        $status = $this->request->getGet('status');
        $data = [
            'title'      => 'Daftar Pengiriman',
            'deliveries' => $this->deliveryModel->getDeliveriesWithOrder($status),
            'status'     => $status,
            'pending'    => $this->deliveryModel->getPendingCount(),
        ];
        return view('kasir/deliveries', $data);
    }

    public function confirmDelivery(int $id)
    {
        $this->deliveryModel->update($id, [
            'status'       => 'delivered',
            'confirmed_by' => $this->userId,
            'confirmed_at' => date('Y-m-d H:i:s'),
            'notes'        => $this->request->getPost('notes') ?: 'Pengiriman dikonfirmasi',
        ]);

        // Update order status
        $delivery = $this->deliveryModel->find($id);
        if ($delivery) {
            $this->orderModel->update($delivery['order_id'], ['status' => 'delivered']);
        }

        return redirect()->back()->with('success', 'Pengiriman berhasil dikonfirmasi!');
    }

    public function updateDelivery(int $id)
    {
        $this->deliveryModel->update($id, [
            'status'          => $this->request->getPost('status'),
            'courier_name'    => $this->request->getPost('courier_name'),
            'tracking_number' => $this->request->getPost('tracking_number'),
            'notes'           => $this->request->getPost('notes'),
            'confirmed_by'    => $this->userId,
        ]);
        return redirect()->back()->with('success', 'Status pengiriman diperbarui!');
    }

    public function salesReport()
    {
        $startDate = $this->request->getGet('start') ?? date('Y-m-01');
        $endDate   = $this->request->getGet('end')   ?? date('Y-m-d');

        $db = \Config\Database::connect();

        $orders = $db->query("
            SELECT o.*, u.name as customer_name
            FROM orders o
            JOIN users u ON u.id = o.user_id
            WHERE o.payment_status = 'confirmed'
              AND DATE(o.created_at) BETWEEN ? AND ?
            ORDER BY o.created_at DESC
        ", [$startDate, $endDate])->getResultArray();

        $summary = $db->query("
            SELECT
                COUNT(*) as total_orders,
                COALESCE(SUM(grand_total), 0) as total_revenue,
                COALESCE(SUM(shipping_cost), 0) as total_shipping,
                COALESCE(SUM(total_amount), 0) as total_sales
            FROM orders
            WHERE payment_status = 'confirmed'
              AND DATE(created_at) BETWEEN ? AND ?
        ", [$startDate, $endDate])->getRowArray();

        $topProducts = $db->query("
            SELECT p.name, p.image, SUM(oi.quantity) as total_sold, SUM(oi.subtotal) as revenue
            FROM order_items oi
            JOIN products p ON p.id = oi.product_id
            JOIN orders o ON o.id = oi.order_id
            WHERE o.payment_status = 'confirmed'
              AND DATE(o.created_at) BETWEEN ? AND ?
            GROUP BY oi.product_id
            ORDER BY total_sold DESC
            LIMIT 10
        ", [$startDate, $endDate])->getResultArray();

        $data = [
            'title'       => 'Laporan Penjualan',
            'orders'      => $orders,
            'summary'     => $summary,
            'topProducts' => $topProducts,
            'startDate'   => $startDate,
            'endDate'     => $endDate,
        ];
        return view('kasir/sales_report', $data);
    }

    public function balanceReport()
    {
        $db = \Config\Database::connect();

        $products = $db->query("
            SELECT p.name, p.price, p.stock, p.expired_date, c.name as category_name,
                   COALESCE(SUM(oi.quantity), 0) as total_sold,
                   COALESCE(SUM(oi.subtotal), 0) as revenue
            FROM products p
            LEFT JOIN categories c ON c.id = p.category_id
            LEFT JOIN order_items oi ON oi.product_id = p.id
            LEFT JOIN orders o ON o.id = oi.order_id AND o.payment_status = 'confirmed'
            WHERE p.is_active = 1
            GROUP BY p.id
            ORDER BY total_sold DESC
        ")->getResultArray();

        $data = [
            'title'    => 'Neraca Produk',
            'products' => $products,
        ];
        return view('kasir/balance_report', $data);
    }

    public function orders()
    {
        $data = [
            'title'  => 'Semua Pesanan',
            'orders' => $this->orderModel->getOrdersWithUser(),
        ];
        return view('kasir/orders', $data);
    }

    public function orderDetail(int $id)
    {
        $order = $this->orderModel->getOrderDetail($id);
        if (!$order) return redirect()->to('/kasir/orders')->with('error', 'Pesanan tidak ditemukan.');

        $data = [
            'title' => 'Detail Pesanan',
            'order' => $order,
            'items' => $this->orderModel->getOrderItems($id),
        ];
        return view('kasir/order_detail', $data);
    }

    public function confirmPayment(int $id)
    {
        $this->orderModel->update($id, [
            'payment_status' => $this->request->getPost('action') === 'confirm' ? 'confirmed' : 'rejected',
            'status'         => $this->request->getPost('action') === 'confirm' ? 'processing' : 'cancelled',
        ]);

        // Update delivery status too
        $delivery = $this->deliveryModel->where('order_id', $id)->first();
        if ($delivery && $this->request->getPost('action') === 'confirm') {
            $this->deliveryModel->update($delivery['id'], ['status' => 'processing']);
        }

        $msg = $this->request->getPost('action') === 'confirm' ? 'Pembayaran dikonfirmasi!' : 'Pembayaran ditolak.';
        return redirect()->back()->with('success', $msg);
    }
}
