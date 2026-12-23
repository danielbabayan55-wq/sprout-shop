<?php

require_once __DIR__ . '/../models/ProductModel.php';

class AdminController extends Controller
{
    private ProductModel $users;

    public function __construct()
    {
        $this->users = new ProductModel();
    }

    public function index(): void
    {

        $products = (new ProductModel())->getAll();
        $this->view('admin', ['products' => $products]);

    }

    public function dashboard(): void
    {
        //подключает файл со статистикой получает цифры передаёт товары и статс на страницу
        require_once __DIR__ . '/../views/dashboard_stats.php';
        $stats = getDashboardStats(Database::connect());

        $this->view('admin_dashboard', ['stats' => $stats]);
    }

    public function addProduct(): void
    {
        $imgPath = ' ';
        //  проверяет, что файл действительно передан и загрузился во временную папку без ошибок.
        if (isset($_FILES['img']) && $_FILES['img']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            // проверяет реальное содержимое файла, а не его расширение в названии
            $mime = mime_content_type($_FILES['img']['tmp_name']);
            if (isset($allowed[$mime])) {
                //генерирует уникальное случайное имя файла
                $fileName = uniqid('prod_', true) . '.' . $allowed[$mime];
                $uploadDir = __DIR__ . '/../public/image/';
                // встроенная безопасная функция PHP, которая переносит проверенный файл из временной папки сервера в каталог проекта
                if (move_uploaded_file($_FILES['img']['tmp_name'], $uploadDir . $fileName)) {
                    $imgPath = '/app/public/image/' . $fileName;
                }
            }
        }

        (new ProductModel())->create([
            'title' => trim($_POST['title'] ?? ''),
            'price' => (float) ($_POST['price'] ?? ''),
            'category_id' => (int) ($_POST['category_id'] ?? ''),
            'is_new' => isset($_POST['is_new']) ? 1 : 0,
            'img' => $imgPath,
            'description' => trim($_POST['description'] ?? ''),
        ]);

        header('Location: /admin');
        exit;
    }

    public function deleteProduct(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            (new ProductModel())->delete($id);
        }
        header('Location: /admin');
        exit;
    }

    public function editForm(): void
    {
        $id = (int) ($_GET['id'] ?? 0);// проверяет яди товара в базе через getById если нет товара возвращает в админ и открывает шаблон admin_edit
        $product = (new ProductModel())->getById($id);
        if (!$product) {
            header('Location: /admin');
            exit;
        }
        $this->view('admin_edit', ['product' => $product]);
    }

    public function updateProduct(): void
    {
        $imgPath = trim($_POST['old_img'] ?? '');

        $imgPath = ' ';
        if (isset($_FILES['img']) && $_FILES['img']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            $mime = mime_content_type($_FILES['img']['tmp_name']);
            if (isset($allowed[$mime])) {
                $fileName = uniqid('prod_', true) . '.' . $allowed[$mime];
                $uploadDir = __DIR__ . '/../public/image/';
                if (move_uploaded_file($_FILES['img']['tmp_name'], $uploadDir . $fileName)) {
                    $imgPath = '/app/public/image/' . $fileName;
                }
            }
        }

        $id = (int) ($_POST['id'] ?? 0);
        (new ProductModel())->update($id, [
            'title' => trim($_POST['title'] ?? ''),
            'price' => (float) ($_POST['price'] ?? 0),
            'old_price' => !empty($_POST['old_price']) ? (float) $_POST['old_price'] : null,
            'category_id' => (int) ($_POST['category_id'] ?? 1),
            'img' => trim($_POST['img'] ?? ''),
            'description' => trim($_POST['description']),
            'is_new' => isset($_POST['is_new']) ? 1 : 0,
            'is_bestseller' => isset($_POST['is_bestseller']) ? 1 : 0,
        ]);
        header('Location: /admin');
        exit;
    }
}