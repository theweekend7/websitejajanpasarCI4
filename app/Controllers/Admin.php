<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\UserModel;
use App\Models\OrderModel;

class Admin extends BaseController
{
    protected ProductModel  $productModel;
    protected CategoryModel $categoryModel;
    protected UserModel     $userModel;
    protected OrderModel    $orderModel;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->userModel     = new UserModel();
        $this->orderModel    = new OrderModel();
    }

    public function dashboard()
    {
        $data = [
            'title'          => 'Dashboard Admin - FoodCatalog',
            'totalProducts'  => $this->productModel->getTotalProducts(),
            'totalCustomers' => $this->userModel->getCustomerCount(),
            'totalRevenue'   => $this->orderModel->getTotalRevenue(),
            'orderCounts'    => $this->orderModel->getStatusCounts(),
            'expiringSoon'   => $this->productModel->getExpiringSoon(30),
            'topProducts'    => $this->orderModel->getTopProducts(5),
            'recentOrders'   => $this->orderModel->getOrdersWithUser(),
        ];
        // Limit recentOrders to 5
        $data['recentOrders'] = array_slice($data['recentOrders'], 0, 5);
        return view('admin/dashboard', $data);
    }

    // ── Products ──────────────────────────────────────────────
    public function products()
    {
        $data = [
            'title'      => 'Kelola Produk - Admin',
            'products'   => $this->productModel->getWithCategory(),
            'categories' => $this->categoryModel->findAll(),
        ];
        return view('admin/products', $data);
    }

    public function createProduct()
    {
        $data = [
            'title'      => 'Tambah Produk - Admin',
            'categories' => $this->categoryModel->findAll(),
        ];
        return view('admin/product_form', $data);
    }

    public function storeProduct()
    {
        $rules = [
            'name'        => 'required|min_length[3]',
            'price'       => 'required|numeric|greater_than[0]',
            'stock'       => 'required|integer|greater_than_equal_to[0]',
            'expired_date'=> 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->withInput();
        }

        $name  = $this->request->getPost('name');
        $image = $this->request->getFile('image');
        $imageName = null;

        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imageName = $image->getRandomName();
            $image->move(FCPATH . 'assets/images/products', $imageName);
        }

        $this->productModel->insert([
            'category_id'  => $this->request->getPost('category_id') ?: null,
            'name'         => $name,
            'slug'         => $this->productModel->generateSlug($name),
            'description'  => $this->request->getPost('description'),
            'price'        => $this->request->getPost('price'),
            'stock'        => $this->request->getPost('stock'),
            'weight'       => $this->request->getPost('weight') ?: 0,
            'image'        => $imageName,
            'expired_date' => $this->request->getPost('expired_date'),
            'is_featured'  => $this->request->getPost('is_featured') ? 1 : 0,
            'is_active'    => 1,
        ]);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function editProduct(int $id)
    {
        $product = $this->productModel->find($id);
        if (!$product) return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');

        $data = [
            'title'      => 'Edit Produk - Admin',
            'product'    => $product,
            'categories' => $this->categoryModel->findAll(),
        ];
        return view('admin/product_form', $data);
    }

    public function updateProduct(int $id)
    {
        $product = $this->productModel->find($id);
        if (!$product) return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');

        $image     = $this->request->getFile('image');
        $imageName = $product['image'];

        if ($image && $image->isValid() && !$image->hasMoved()) {
            // Delete old image
            if ($imageName && file_exists(FCPATH . 'assets/images/products/' . $imageName)) {
                unlink(FCPATH . 'assets/images/products/' . $imageName);
            }
            $imageName = $image->getRandomName();
            $image->move(FCPATH . 'assets/images/products', $imageName);
        }

        $name = $this->request->getPost('name');
        $this->productModel->update($id, [
            'category_id'  => $this->request->getPost('category_id') ?: null,
            'name'         => $name,
            'slug'         => ($product['name'] !== $name) ? $this->productModel->generateSlug($name) : $product['slug'],
            'description'  => $this->request->getPost('description'),
            'price'        => $this->request->getPost('price'),
            'stock'        => $this->request->getPost('stock'),
            'weight'       => $this->request->getPost('weight') ?: 0,
            'image'        => $imageName,
            'expired_date' => $this->request->getPost('expired_date'),
            'is_featured'  => $this->request->getPost('is_featured') ? 1 : 0,
        ]);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil diperbarui!');
    }

    public function deleteProduct(int $id)
    {
        $product = $this->productModel->find($id);
        if ($product && $product['image'] && file_exists(FCPATH . 'assets/images/products/' . $product['image'])) {
            unlink(FCPATH . 'assets/images/products/' . $product['image']);
        }
        $this->productModel->delete($id);
        return redirect()->to('/admin/products')->with('success', 'Produk berhasil dihapus!');
    }

    public function toggleProduct(int $id)
    {
        $product = $this->productModel->find($id);
        if ($product) {
            $this->productModel->update($id, ['is_active' => !$product['is_active']]);
        }
        return redirect()->back()->with('success', 'Status produk diperbarui.');
    }

    // ── Categories ────────────────────────────────────────────
    public function categories()
    {
        $data = [
            'title'      => 'Kelola Kategori - Admin',
            'categories' => $this->categoryModel->getWithProductCount(),
        ];
        return view('admin/categories', $data);
    }

    public function storeCategory()
    {
        $name = $this->request->getPost('name');
        $slug = strtolower(preg_replace('/\s+/', '-', trim($name)));
        $this->categoryModel->insert([
            'name' => $name,
            'slug' => $slug,
            'icon' => $this->request->getPost('icon') ?: 'bi-tag',
        ]);
        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function deleteCategory(int $id)
    {
        $this->categoryModel->delete($id);
        return redirect()->back()->with('success', 'Kategori berhasil dihapus!');
    }

    // ── Customers ─────────────────────────────────────────────
    public function customers()
    {
        $data = [
            'title'     => 'Data Customer - Admin',
            'customers' => $this->userModel->getCustomers(),
        ];
        return view('admin/customers', $data);
    }

    public function customerDetail(int $id)
    {
        $customer = $this->userModel->find($id);
        if (!$customer || $customer['role'] !== 'customer') {
            return redirect()->to('/admin/customers')->with('error', 'Customer tidak ditemukan.');
        }
        $orders = $this->orderModel->getOrdersWithUser($id);
        $data = [
            'title'    => 'Detail Customer - Admin',
            'customer' => $customer,
            'orders'   => $orders,
        ];
        return view('admin/customer_detail', $data);
    }

    public function toggleCustomer(int $id)
    {
        $user = $this->userModel->find($id);
        if ($user) {
            $this->userModel->update($id, ['is_active' => !$user['is_active']]);
        }
        return redirect()->back()->with('success', 'Status customer diperbarui.');
    }

    // ── Orders ────────────────────────────────────────────────
    public function orders()
    {
        $data = [
            'title'  => 'Kelola Pesanan - Admin',
            'orders' => $this->orderModel->getOrdersWithUser(),
        ];
        return view('admin/orders', $data);
    }

    public function updateOrderStatus(int $id)
    {
        $status = $this->request->getPost('status');
        $this->orderModel->update($id, ['status' => $status]);
        return redirect()->back()->with('success', 'Status pesanan diperbarui.');
    }

    // ── Bank Accounts ─────────────────────────────────────────
    public function bankAccounts()
    {
        $db = \Config\Database::connect();
        $accounts = $db->table('bank_accounts')->orderBy('bank_name')->get()->getResultArray();
        $data = [
            'title'    => 'Rekening Bank - Admin',
            'accounts' => $accounts,
        ];
        return view('admin/bank_accounts', $data);
    }

    public function storeBankAccount()
    {
        $db = \Config\Database::connect();
        $db->table('bank_accounts')->insert([
            'bank_name'      => $this->request->getPost('bank_name'),
            'account_number' => $this->request->getPost('account_number'),
            'account_name'   => $this->request->getPost('account_name'),
        ]);
        return redirect()->back()->with('success', 'Rekening berhasil ditambahkan!');
    }

    public function deleteBankAccount(int $id)
    {
        $db = \Config\Database::connect();
        $db->table('bank_accounts')->delete(['id' => $id]);
        return redirect()->back()->with('success', 'Rekening berhasil dihapus!');
    }

    // ── Laporan Penjualan ─────────────────────────────────────
    public function salesReport()
    {
        $startDate = $this->request->getGet('start') ?? date('Y-m-01');
        $endDate   = $this->request->getGet('end')   ?? date('Y-m-d');
        $groupBy   = $this->request->getGet('group')  ?? 'daily';

        $db = \Config\Database::connect();

        // Orders in range
        $orders = $db->query("
            SELECT o.*, u.name as customer_name
            FROM orders o
            JOIN users u ON u.id = o.user_id
            WHERE o.payment_status = 'confirmed'
              AND DATE(o.created_at) BETWEEN ? AND ?
            ORDER BY o.created_at DESC
        ", [$startDate, $endDate])->getResultArray();

        // Summary
        $summary = $db->query("
            SELECT
                COUNT(*) as total_orders,
                COALESCE(SUM(grand_total), 0)   as total_revenue,
                COALESCE(SUM(shipping_cost), 0) as total_shipping,
                COALESCE(SUM(total_amount), 0)  as total_sales
            FROM orders
            WHERE payment_status = 'confirmed'
              AND DATE(created_at) BETWEEN ? AND ?
        ", [$startDate, $endDate])->getRowArray();

        // Revenue chart grouped
        $groupExpr = $groupBy === 'monthly'
            ? "DATE_FORMAT(o.created_at, '%Y-%m')"
            : "DATE(o.created_at)";

        $chartData = $db->query("
            SELECT {$groupExpr} as period, COALESCE(SUM(grand_total), 0) as revenue
            FROM orders o
            WHERE o.payment_status = 'confirmed'
              AND DATE(o.created_at) BETWEEN ? AND ?
            GROUP BY period
            ORDER BY period ASC
        ", [$startDate, $endDate])->getResultArray();

        // Top products
        $topProducts = $db->query("
            SELECT p.name, p.image,
                   SUM(oi.quantity) as total_sold,
                   SUM(oi.subtotal) as revenue
            FROM order_items oi
            JOIN products p ON p.id = oi.product_id
            JOIN orders o   ON o.id = oi.order_id
            WHERE o.payment_status = 'confirmed'
              AND DATE(o.created_at) BETWEEN ? AND ?
            GROUP BY oi.product_id
            ORDER BY total_sold DESC
            LIMIT 10
        ", [$startDate, $endDate])->getResultArray();

        // Revenue by category
        $byCategory = $db->query("
            SELECT c.name as category_name,
                   SUM(oi.quantity) as total_sold,
                   SUM(oi.subtotal) as revenue
            FROM order_items oi
            JOIN products p  ON p.id = oi.product_id
            JOIN categories c ON c.id = p.category_id
            JOIN orders o    ON o.id = oi.order_id
            WHERE o.payment_status = 'confirmed'
              AND DATE(o.created_at) BETWEEN ? AND ?
            GROUP BY c.id
            ORDER BY revenue DESC
        ", [$startDate, $endDate])->getResultArray();

        $data = [
            'title'       => 'Laporan Penjualan - Admin',
            'orders'      => $orders,
            'summary'     => $summary,
            'chartData'   => $chartData,
            'topProducts' => $topProducts,
            'byCategory'  => $byCategory,
            'startDate'   => $startDate,
            'endDate'     => $endDate,
            'groupBy'     => $groupBy,
        ];
        return view('admin/sales-report', $data);
    }

    public function exportSalesReport()
    {
        $startDate = $this->request->getGet('start') ?? date('Y-m-01');
        $endDate   = $this->request->getGet('end')   ?? date('Y-m-d');

        $db = \Config\Database::connect();
        $orders = $db->query("
            SELECT o.order_code, u.name as customer_name,
                   o.total_amount, o.shipping_cost, o.grand_total,
                   o.payment_status, o.status, o.created_at
            FROM orders o
            JOIN users u ON u.id = o.user_id
            WHERE o.payment_status = 'confirmed'
              AND DATE(o.created_at) BETWEEN ? AND ?
            ORDER BY o.created_at DESC
        ", [$startDate, $endDate])->getResultArray();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="laporan_penjualan_' . $startDate . '_' . $endDate . '.csv"');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['Kode Order', 'Customer', 'Subtotal', 'Ongkir', 'Total', 'Status Bayar', 'Status Order', 'Tanggal']);
        foreach ($orders as $o) {
            fputcsv($output, [
                $o['order_code'], $o['customer_name'],
                $o['total_amount'], $o['shipping_cost'], $o['grand_total'],
                $o['payment_status'], $o['status'], $o['created_at'],
            ]);
        }
        fclose($output);
        exit;
    }

}