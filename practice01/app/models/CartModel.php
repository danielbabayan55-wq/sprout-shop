<?php

class CartModel extends Database
{
    private \PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function createCart(?int $userId, float $totalPrice, array $cartItems)
    {
        $stmt = $this->db->prepare("INSERT INTO orders (user_id, total_price) VALUES (:user_id, :total_price)");
        $stmt->execute(['user_id' => $userId, 'total_price' => $totalPrice]);

        $cartId = $this->db->lastInsertId();

        foreach($cartItems as $item){
            $stmt = $this->db->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (:order_id, :product_id, :quantity, :price)");
            $stmt->execute([
                'order_id'   => $cartId, 
                'product_id' => $item['id'], 
                'quantity'   => $item['qty'], 
                'price'      => $item['price']
                ]);
        }
        return $cartId;
    }
}