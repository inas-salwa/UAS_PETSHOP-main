<?php

class OrderController extends Controller
{
    private $orderModel;

    public function __construct()
    {
        $this->requireLogin();
        $this->orderModel = $this->model('Order');
    }

    public function index()
    {
        $isAdmin = ($_SESSION['user_role'] ?? '') === 'admin';

        if ($isAdmin) {
            $orders = $this->orderModel->getAll();
        } else {
            $orders = $this->orderModel->getByUser((int) $_SESSION['user_id']);
        }

        $data = [
            'title' => $isAdmin ? 'Data Pesanan' : 'Pesanan Saya',
            'orders' => $orders,
            'isAdmin' => $isAdmin
        ];

        $this->view('layouts/header', $data);
        $this->view('orders/index', $data);
        $this->view('layouts/footer');
    }

    public function show($id)
    {
        $isAdmin = ($_SESSION['user_role'] ?? '') === 'admin';
        $order = $this->orderModel->find($id);

        if (!$order) {
            $_SESSION['error'] = "Pesanan tidak ditemukan.";
            header("Location: " . BASE_URL . "index.php?url=order");
            exit;
        }

        if (!$isAdmin && (int) $order['user_id'] !== (int) $_SESSION['user_id']) {
            $_SESSION['error'] = "Anda tidak memiliki akses ke pesanan ini.";
            header("Location: " . BASE_URL . "index.php?url=order");
            exit;
        }

        $data = [
            'title' => 'Detail Pesanan',
            'order' => $order,
            'items' => $this->orderModel->getDetails($id),
            'isAdmin' => $isAdmin
        ];

        $this->view('layouts/header', $data);
        $this->view('orders/show', $data);
        $this->view('layouts/footer');
    }

    public function updateStatus($id)
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header("Location: " . BASE_URL . "index.php?url=order");
            exit;
        }

        $allowedStatus = ['pending', 'paid', 'processing', 'shipped', 'delivered', 'cancelled'];
        $status = $_POST['status'] ?? '';

        if (!in_array($status, $allowedStatus)) {
            $_SESSION['error'] = "Status tidak valid.";
            header("Location: " . BASE_URL . "index.php?url=order/show/" . $id);
            exit;
        }

        if ($this->orderModel->updateStatus($id, $status)) {
            $_SESSION['success'] = "Status pesanan berhasil diperbarui.";
        } else {
            $_SESSION['error'] = "Status pesanan gagal diperbarui.";
        }

        header("Location: " . BASE_URL . "index.php?url=order/show/" . $id);
        exit;
    }

    public function delete($id)
    {
        $this->requireAdmin();

        $order = $this->orderModel->find($id);

        if (!$order) {
            $_SESSION['error'] = "Pesanan tidak ditemukan.";
            header("Location: " . BASE_URL . "index.php?url=order");
            exit;
        }

        if ($this->orderModel->delete($id)) {
            $_SESSION['success'] = "Pesanan berhasil dihapus.";
        } else {
            $_SESSION['error'] = "Pesanan gagal dihapus.";
        }

        header("Location: " . BASE_URL . "index.php?url=order");
        exit;
    }
}