<?php

namespace App\Models;

use Framework\Core\Model;
use InvalidArgumentException;
use LogicException;

class PurchaseOrderDetail extends Model
{
    protected static ?string $tableName = 'purchase_order_details';
    protected static ?string $primaryKey = 'order_id';

    protected ?int $order_id = null;
    protected ?int $product_id = null;
    protected ?string $product_name = null;
    protected ?string $unit_price = null;

    public static function getForOrder(int $orderId): ?self
    {
        if ($orderId < 1) {
            throw new InvalidArgumentException('Order ID must be a positive integer.');
        }

        return self::getOne($orderId);
    }

    public static function getForUser(int $userId): array
    {
        if ($userId < 1) {
            throw new InvalidArgumentException('User ID must be a positive integer.');
        }

        return self::getAll(
            'order_id IN (
                SELECT id
                FROM orders
                WHERE user_id = ? AND order_type = ?
            )',
            [$userId, Order::TYPE_PURCHASE],
            'order_id DESC'
        );
    }

    public function getOrderId(): ?int
    {
        return $this->order_id;
    }

    public function getProductId(): ?int
    {
        return $this->product_id;
    }

    public function getProductName(): ?string
    {
        return $this->product_name;
    }

    public function getUnitPrice(): ?string
    {
        return $this->unit_price;
    }

    public function setOrderId(int $orderId): self
    {
        if ($orderId < 1) {
            throw new InvalidArgumentException('Order ID must be a positive integer.');
        }

        $this->order_id = $orderId;
        return $this;
    }

    public function setProductId(int $productId): self
    {
        if ($productId < 1) {
            throw new InvalidArgumentException('Product ID must be a positive integer.');
        }

        $this->product_id = $productId;
        return $this;
    }

    public function setProductName(string $productName): self
    {
        $productName = trim($productName);
        if ($productName === '') {
            throw new InvalidArgumentException('Product name cannot be empty.');
        }

        $this->product_name = $productName;
        return $this;
    }

    public function setUnitPrice(string $unitPrice): self
    {
        if (!is_numeric($unitPrice) || (float) $unitPrice < 0) {
            throw new InvalidArgumentException('Unit price must be a non-negative number.');
        }

        $this->unit_price = $unitPrice;
        return $this;
    }

    public function save(): void
    {
        if ($this->order_id === null
            || $this->product_id === null
            || $this->product_name === null
            || $this->unit_price === null
        ) {
            throw new LogicException('Order ID, product ID, product name and unit price are required.');
        }

        self::executeRawSQL(
            'INSERT INTO `purchase_order_details` (`order_id`, `product_id`, `product_name`, `unit_price`)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
                `product_id` = VALUES(`product_id`),
                `product_name` = VALUES(`product_name`),
                `unit_price` = VALUES(`unit_price`)',
            [$this->order_id, $this->product_id, $this->product_name, $this->unit_price]
        );
    }
}
