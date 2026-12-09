<?php
class ProductController
{
    private Product $product;

    public function __construct(PDO $pdo)
    {
        $this->product = new Product($pdo);
    }

    public function index(): void
    {
        $categories = $this->product->getCategories();
        $categoryId = isset($_GET['category_id']) && $_GET['category_id'] !== ''
            ? filter_var($_GET['category_id'], FILTER_VALIDATE_INT)
            : null;

        if ($categoryId !== null && $categoryId === false) {
            $categoryId = null;
        }
        if ($categoryId !== null && !$this->product->categoryExists($categoryId)) {
            $categoryId = null;
        }

        $products = $this->product->getAll($categoryId);
        $message = $_SESSION['message'] ?? '';
        $messageType = $_SESSION['message_type'] ?? 'success';
        unset($_SESSION['message'], $_SESSION['message_type']);

        require __DIR__ . '/../views/products.php';
    }

    public function store(): void
    {
        $this->verifyCsrf();
        $name = trim($_POST['name'] ?? '');
        $price = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_FLOAT);
        $quantity = filter_var($_POST['quantity'] ?? '', FILTER_VALIDATE_INT);
        $categoryId = filter_var($_POST['category_id'] ?? '', FILTER_VALIDATE_INT);

        if ($name === '' || mb_strlen($name) > 150 || $price === false || $price < 0 ||
            $quantity === false || $quantity < 0 || $categoryId === false ||
            !$this->product->categoryExists((int)$categoryId)) {
            $this->flash('Vui lòng nhập đầy đủ thông tin hợp lệ.', 'danger');
        } else {
            $this->product->create($name, (float)$price, (int)$quantity, (int)$categoryId);
            $this->flash('Thêm sản phẩm thành công!', 'success');
        }

        header('Location: index.php');
        exit;
    }

    public function delete(): void
    {
        $this->verifyCsrf();
        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
        if ($id && $id > 0 && $this->product->delete((int)$id)) {
            $this->flash('Đã xóa sản phẩm.', 'success');
        } else {
            $this->flash('Không thể xóa sản phẩm.', 'danger');
        }

        header('Location: index.php');
        exit;
    }

    private function verifyCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(403);
            exit('Yêu cầu không hợp lệ (CSRF). Vui lòng tải lại trang.');
        }
    }

    private function flash(string $message, string $type): void
    {
        $_SESSION['message'] = $message;
        $_SESSION['message_type'] = $type;
    }
}
