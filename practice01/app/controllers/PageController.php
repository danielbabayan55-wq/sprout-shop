<?php

require_once __DIR__ . '/../models/ProductModel.php';

class PageController extends Controller
{
   public function index()
   {
      $model = new ProductModel();
      $this->view('home', ['newArrivals' => $model->getNewArrivals(), 'bestsellers' => $model->getBestsellers()]);

   }

   public function plants()
   {
      $sort = $_GET['sort'] ?? '';
      $products = (new ProductModel())->getByCategory('plants', $sort);
      $this->view('plants', ['products' => $products]);
   }

   public function allProducts()
   {
      $sort = $_GET['sort'] ?? '';
      $products = (new ProductModel())->getAll($sort);
      $this->view('allproducts', ['products' => $products]);
   }

   public function pots()
   {
      $sort = $_GET['sort'] ?? '';
      $products = (new ProductModel())->getByCategory('pots', $sort);
      $this->view('pots', ['products' => $products]);
   }

   public function subscriptions()
   {
      $products = (new ProductModel())->getByCategory('subscriptions');
      $this->view('subscriptions', ['products' => $products]);
   }

   public function sale()
   {
      $sort = $_GET['sort'] ?? '';
      $products = (new ProductModel())->getSale($sort);
      $this->view('sale', ['products' => $products]);
   }

   public function newArrivals()
   {
      $sort = $_GET['sort'] ?? '';
      $products = (new ProductModel())->getNewArrivals($sort);
      $this->view('newarivals', ['products' => $products]);
   }

   public function product()
   {
      $id = (int) ($_GET['id'] ?? 1);
      $bestsellers = (new ProductModel())->getBestsellers();
      $product = (new ProductModel())->getById($id);
      $this->view('product', ['product' => $product, 'bestsellers' => $bestsellers]);
   }

   public function info()
   {
      $pages = [
         'about' => ['About Us', 'Sprout is a small shop for plants and pots. We help you make your home greener.'],
         'contact' => ['Contact Us', 'Address: 500 Terry Francine Street, San Francisco, CA 94158. Email: info@mysite.com'],
         'faq' => ['FAQ', 'How often should I water my plant? It depends on the plant, check its description.'],
         'privacy' => ['Privacy Policy', 'We use your data only to process your orders.'],
         'terms' => ['Terms of Service', 'By using this site you agree to our rules of ordering and payment.'],
         'careers' => ['Careers', 'We have no open positions right now.'],
         'press' => ['Press', 'For media questions write to info@mysite.com.'],
      ];

      $key = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
      if (!is_string($key) || !isset($pages[$key])) {
         http_response_code(404);
         [$title, $text] = ['Page not found', 'Sorry, this page does not exist.'];
      } else {
         [$title, $text] = $pages[$key];
      }
      require __DIR__ . '/../views/info.php';
   }
}