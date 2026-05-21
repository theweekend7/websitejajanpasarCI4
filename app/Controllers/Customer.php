<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Customer extends BaseController
{
    protected $productModel;
    protected $categoryModel;
    protected $cartModel;
    protected $orderModel;
    protected $userId;

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ): void {
        // WAJIB dipanggil terlebih dahulu
        parent::initController($request, $response, $logger);

        // Load semua model
        $this->productModel  = model('ProductModel');
        $this->categoryModel = model('CategoryModel');
        $this->cartModel     = model('CartModel');
        $this->orderModel    = model('OrderModel');

        // Ambil user ID dari session
        $this->userId = (int) session()->get('user_id');
    }

    public function catalog()
    {
        $categoryId = $this->request->getGet('category');
        $keyword    = $this->request->getGet('q');

        if ($keyword) {
            $products = $this->productModel->searchProducts($keyword);
        } else {
            $products = $this->productModel->getActiveProducts($categoryId);
        }

        $data = [
            'title'      => 'Katalog Produk',
            'products'   => $products,
            'categories' => $this->categoryModel->getWithProductCount(),
            'cartCount'  => $this->cartModel->getCartCount($this->userId),
            'categoryId' => $categoryId,
            'keyword'    => $keyword,
        ];

        return view('customer/catalog', $data);
    }

    public function productDetail(string $slug)
    {
        $product = $this->productModel->getBySlug($slug);
        if (!$product) {
            return redirect()->to('/customer/catalog')
                             ->with('error', 'Produk tidak ditemukan.');
        }

        $data = [
            'title'     => $product['name'],
            'product'   => $product,
            'related'   => $this->productModel->getActiveProducts($product['category_id'], 4),
            'cartCount' => $this->cartModel->getCartCount($this->userId),
        ];

        return view('customer/product_detail', $data);
    }

    public function cart()
    {
        $cartItems = $this->cartModel->getCartWithProducts($this->userId);

        $data = [
            'title'     => 'Keranjang Belanja',
            'cartItems' => $cartItems,
            'cartTotal' => $this->cartModel->getCartTotal($this->userId),
            'cartCount' => count($cartItems),
        ];

        return view('customer/cart', $data);
    }

    public function addToCart()
    {
        $productId = (int) $this->request->getPost('product_id');
        $quantity  = (int) ($this->request->getPost('quantity') ?: 1);

        $product = $this->productModel->find($productId);
        if (!$product || empty($product['is_active'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Produk tidak tersedia.'
            ]);
        }

        if ($product['stock'] < $quantity) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Stok tidak mencukupi.'
            ]);
        }

        $this->cartModel->addOrUpdate($this->userId, $productId, $quantity);
        $count = $this->cartModel->getCartCount($this->userId);

        return $this->response->setJSON([
            'success'    => true,
            'message'    => 'Produk ditambahkan ke keranjang!',
            'cart_count' => $count,
        ]);
    }

    public function updateCart()
    {
        $cartId   = (int) $this->request->getPost('cart_id');
        $quantity = (int) $this->request->getPost('quantity');

        if ($quantity <= 0) {
            $this->cartModel->delete($cartId);
        } else {
            $this->cartModel->update($cartId, ['quantity' => $quantity]);
        }

        $total = $this->cartModel->getCartTotal($this->userId);
        $count = $this->cartModel->getCartCount($this->userId);

        return $this->response->setJSON([
            'success'    => true,
            'cart_total' => $total,
            'cart_count' => $count,
        ]);
    }

    public function removeFromCart()
    {
        $cartId = (int) $this->request->getPost('cart_id');
        $this->cartModel->delete($cartId);

        $total = $this->cartModel->getCartTotal($this->userId);
        $count = $this->cartModel->getCartCount($this->userId);

        return $this->response->setJSON([
            'success'    => true,
            'cart_total' => $total,
            'cart_count' => $count,
        ]);
    }

    public function checkout()
    {
        $cartItems = $this->cartModel->getCartWithProducts($this->userId);
        if (empty($cartItems)) {
            return redirect()->to('/customer/cart')
                             ->with('error', 'Keranjang belanja kosong.');
        }

        $db = \Config\Database::connect();
        $bankAccounts = $db->table('bank_accounts')
                           ->where('is_active', 1)
                           ->get()
                           ->getResultArray();

        $data = [
            'title'        => 'Checkout',
            'cartItems'    => $cartItems,
            'cartTotal'    => $this->cartModel->getCartTotal($this->userId),
            'shippingCost' => 15000,
            'bankAccounts' => $bankAccounts,
            'cartCount'    => count($cartItems),
        ];

        return view('customer/checkout', $data);
    }

    public function placeOrder()
    {
        $cartItems = $this->cartModel->getCartWithProducts($this->userId);
        if (empty($cartItems)) {
            return redirect()->to('/customer/cart')
                             ->with('error', 'Keranjang belanja kosong.');
        }

        $total        = $this->cartModel->getCartTotal($this->userId);
        $shippingCost = 15000;
        $grandTotal   = $total + $shippingCost;
        $bankId       = (int) $this->request->getPost('bank_id');
        $deliverySchedule = $this->request->getPost('delivery_schedule');
        $deliveryAddress  = $this->request->getPost('delivery_address');
        $deliveryNotes    = $this->request->getPost('delivery_notes');

        $db = \Config\Database::connect();
        $bank = $db->table('bank_accounts')
                   ->where('id', $bankId)
                   ->get()
                   ->getRowArray();

        $db->transStart();

        $orderData = [
            'order_code'       => $this->orderModel->generateOrderCode(),
            'user_id'          => $this->userId,
            'total_amount'     => $total,
            'shipping_cost'    => $shippingCost,
            'grand_total'      => $grandTotal,
            'payment_bank'     => $bank ? $bank['bank_name'] : '',
            'payment_account'  => $bank ? $bank['account_number'] : '',
            'payment_status'   => 'pending',
            'delivery_schedule'=> $deliverySchedule,
            'delivery_address' => $deliveryAddress,
            'delivery_notes'   => $deliveryNotes,
            'status'           => 'pending',
        ];

        $orderId = $this->orderModel->insert($orderData);

        foreach ($cartItems as $item) {
            $db->table('order_items')->insert([
                'order_id'   => $orderId,
                'product_id' => $item['product_id'],
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
                'subtotal'   => $item['price'] * $item['quantity'],
            ]);

            // Kurangi stok produk
            $this->productModel->update($item['product_id'], [
                'stock' => max(0, $item['stock'] - $item['quantity'])
            ]);
        }

        // Insert delivery record
        $db->table('deliveries')->insert([
            'order_id' => $orderId,
            'status'   => 'pending',
            'notes'    => 'Pesanan baru, menunggu konfirmasi pembayaran',
        ]);

        $this->cartModel->clearCart($this->userId);
        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to('/customer/cart')
                             ->with('error', 'Terjadi kesalahan saat memproses pesanan.');
        }

        $order = $this->orderModel->find($orderId);

        // WhatsApp message
        $waMsg = urlencode(
            "Halo, saya ingin konfirmasi pembayaran pesanan:\n" .
            "Kode Pesanan: {$order['order_code']}\n" .
            "Total: Rp " . number_format($grandTotal, 0, ',', '.') . "\n" .
            "Bank: {$order['payment_bank']} - {$order['payment_account']}\n" .
            "Jadwal Pengiriman: " . ($deliverySchedule ? date('d/m/Y H:i', strtotime($deliverySchedule)) : '-') . "\n" .
            "Mohon konfirmasi pembayaran. Terima kasih!"
        );

        return redirect()->to("/customer/orders/{$order['order_code']}")
                         ->with('success', 'Pesanan berhasil dibuat!')
                         ->with('wa_message', $waMsg)
                         ->with('wa_number', '6289696360263');
    }

    public function orders()
    {
        $data = [
            'title'     => 'Riwayat Pesanan',
            'orders'    => $this->orderModel->getOrdersWithUser($this->userId),
            'cartCount' => $this->cartModel->getCartCount($this->userId),
        ];

        return view('customer/orders', $data);
    }

    public function orderDetail(string $orderCode)
    {
        $order = $this->orderModel->db->table('orders')
            ->where('order_code', $orderCode)
            ->where('user_id', $this->userId)
            ->get()
            ->getRowArray();

        if (!$order) {
            return redirect()->to('/customer/orders')
                             ->with('error', 'Pesanan tidak ditemukan.');
        }

        $items = $this->orderModel->getOrderItems($order['id']);

        $waMsg = urlencode(
            "Halo, konfirmasi pembayaran:\n" .
            "Kode: {$order['order_code']}\n" .
            "Total: Rp " . number_format($order['grand_total'], 0, ',', '.')
        );

        $data = [
            'title'     => 'Detail Pesanan ' . $orderCode,
            'order'     => $order,
            'items'     => $items,
            'waMsg'     => $waMsg,
            'waNumber'  => '6289696360263',
            'cartCount' => $this->cartModel->getCartCount($this->userId),
        ];

        return view('customer/order_detail', $data);
    }

    public function profile()
    {
        $userModel = model('UserModel');
        $user = $userModel->find($this->userId);

        $data = [
            'title'     => 'Profil Saya',
            'user'      => $user,
            'orders'    => $this->orderModel->getOrdersWithUser($this->userId),
            'cartCount' => $this->cartModel->getCartCount($this->userId),
        ];

        return view('customer/profile', $data);
    }

    public function updateProfile()
    {
        $userModel = model('UserModel');

        $update = [
            'name'    => $this->request->getPost('name'),
            'phone'   => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
        ];

        if ($this->request->getPost('password')) {
            $update['password'] = password_hash(
                $this->request->getPost('password'), 
                PASSWORD_DEFAULT
            );
        }

        $userModel->update($this->userId, $update);
        session()->set('user_name', $update['name']);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
}