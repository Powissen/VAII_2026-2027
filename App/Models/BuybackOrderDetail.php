<?php

namespace App\Models;

use Framework\Core\Model;
use InvalidArgumentException;
use LogicException;

class BuybackOrderDetail extends Model
{
    protected static ?string $tableName = 'buyback_order_details';
    protected static ?string $primaryKey = 'order_id';

    protected ?int $order_id = null;
    protected ?string $device_name = null;
    protected ?string $device_description = null;
    protected ?string $pickup_at = null;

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
            [$userId, Order::TYPE_BUYBACK],
            'order_id DESC'
        );
    }

    public function getOrderId(): ?int
    {
        return $this->order_id;
    }

    public function getDeviceName(): ?string
    {
        return $this->device_name;
    }

    public function getDeviceDescription(): ?string
    {
        return $this->device_description;
    }

    public function getPickupAt(): ?string
    {
        return $this->pickup_at;
    }

    public function setOrderId(int $orderId): self
    {
        if ($orderId < 1) {
            throw new InvalidArgumentException('Order ID must be a positive integer.');
        }

        $this->order_id = $orderId;
        return $this;
    }

    public function setDeviceName(string $deviceName): self
    {
        $deviceName = trim($deviceName);
        if ($deviceName === '') {
            throw new InvalidArgumentException('Device name cannot be empty.');
        }

        $this->device_name = $deviceName;
        return $this;
    }

    public function setDeviceDescription(string $deviceDescription): self
    {
        $deviceDescription = trim($deviceDescription);
        if ($deviceDescription === '') {
            throw new InvalidArgumentException('Device description cannot be empty.');
        }

        $this->device_description = $deviceDescription;
        return $this;
    }

    public function setPickupAt(?string $pickupAt): self
    {
        $this->pickup_at = $pickupAt;
        return $this;
    }

    public function save(): void
    {
        if ($this->order_id === null || $this->device_name === null || $this->device_description === null) {
            throw new LogicException('Order ID, device name and device description are required.');
        }

        self::executeRawSQL(
            'INSERT INTO `buyback_order_details` (`order_id`, `device_name`, `device_description`, `pickup_at`)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
                `device_name` = VALUES(`device_name`),
                `device_description` = VALUES(`device_description`),
                `pickup_at` = VALUES(`pickup_at`)',
            [$this->order_id, $this->device_name, $this->device_description, $this->pickup_at]
        );
    }
}
