<?php

require_once __DIR__ . '/../models/CartModel.php';
require_once __DIR__ . '/../models/ProductModel.php';

class CartController extends Controller
{
    private CartModel $cart;

    public function __construct()
    {
        $this->cart = new CartModel();
    }

    public function index(): void
    {
        $cart = $_SESSION['cart'] ?? [];

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }
        $this->view('cart', ['cart' => $cart, 'total' => $total]);

    }

    public function add(): void
    {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $qty = max(1, (int) ($_POST['qty'] ?? 1));

        $product = (new ProductModel())->getById($productId);

        if ($product) {
            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId]['qty'] += $qty;
            } else {
                $_SESSION['cart'][$productId] = [
                    'id' => $product['id'],
                    'title' => $product['title'],
                    'price' => $product['price'],
                    'img' => $product['img'],
                    'qty' => $qty,
                ];
            }
        }

        header('Location: /cart');
        exit();
    }

    public function update():void
    {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $qty = max(1, (int)($_POST['qty'] ?? 1));
// если в корзине есть уже этот заказ то обновляет его количество в сессии и возвращает его в корзину
        if (isset($_SESSION['cart'][$productId])){
            $_SESSION['cart'][$productId]['qty'] = $qty;
        }

        header('Location: /cart');
        exit;
    }

    public function remove(): void
    {
        $productId = (int) ($_POST['product_id'] ?? 0);
        unset($_SESSION['cart'][$productId]);

        header('Location: /cart');
        exit;
    }

    public function checkout(): void
    {
        $cart = $_SESSION['cart'] ?? [];
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }

        $userId = $_SESSION['user']['id'] ?? null;
        (new CartModel())->createCart($userId, $total, $cart);
        unset($_SESSION['cart']);

        header('Location: /account');
        exit;
    }
}