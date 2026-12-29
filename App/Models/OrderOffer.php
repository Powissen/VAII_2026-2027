<?php

namespace App\Models;

use Framework\Core\Model;
use InvalidArgumentException;
use LogicException;

class OrderOffer extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_WITHDRAWN = 'withdrawn';

    private const STATUS_LABELS = [
        self::STATUS_PENDING => 'Čaká na odpoveď',
        self::STATUS_ACCEPTED => 'Prijatá zákazníkom',
        self::STATUS_REJECTED => 'Odmietnutá zákazníkom',
        self::STATUS_WITHDRAWN => 'Stiahnutá',
    ];

    protected static ?string $tableName = 'order_offers';

    protected ?int $id = null;
    protected ?int $order_id = null;
    protected ?string $amount = null;
    protected ?string $description = null;
    protected ?string $status = null;
    protected ?string $created_at = null;
    protected ?string $responded_at = null;

    public static function getForUser(int $userId): array
    {
        if ($userId < 1) {
            throw new InvalidArgumentException('User ID must be a positive integer.');
        }

        return self::getAll(
            'order_id IN (
                SELECT id
                FROM orders
                WHERE user_id = ? AND order_type IN (?, ?)
            )',
            [$userId, Order::TYPE_SERVICE, Order::TYPE_BUYBACK],
            'created_at DESC, id DESC'
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOrderId(): ?int
    {
        return $this->order_id;
    }

    public function getAmount(): ?string
    {
        return $this->amount;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getStatusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? 'Neznámy stav ponuky';
    }

    public function getCreatedAt(): ?string
    {
        return $this->created_at;
    }

    public function getRespondedAt(): ?string
    {
        return $this->responded_at;
    }


    public function setOrderId(int $orderId): self
    {
        if ($orderId < 1) {
            throw new InvalidArgumentException('Order ID must be a positive integer.');
        }

        $this->order_id = $orderId;
        return $this;
    }

    public function setAmount(string $amount): self
    {
        $amount = trim($amount);
        if (!is_numeric($amount) || (float) $amount <= 0) {
            throw new InvalidArgumentException('Offer amount must be greater than zero.');
        }

        $this->amount = $amount;
        return $this;
    }

    public function setDescription(string $description): self
    {
        $description = trim($description);
        if ($description === '') {
            throw new InvalidArgumentException('Offer description cannot be empty.');
        }

        $this->description = $description;
        return $this;
    }

    public function setStatus(string $status): self
    {
        if (!in_array($status, [
            self::STATUS_PENDING,
            self::STATUS_ACCEPTED,
            self::STATUS_REJECTED,
            self::STATUS_WITHDRAWN,
        ], true)) {
            throw new InvalidArgumentException('Unknown offer status.');
        }

        $this->status = $status;
        return $this;
    }

    public function setRespondedAt(string $respondedAt): self
    {
        $this->responded_at = $respondedAt;
        return $this;
    }

    public function save(): void
    {
        if ($this->order_id === null || $this->amount === null
            || $this->description === null || $this->status === null
        ) {
            throw new LogicException('Order, amount, description and status are required for an offer.');
        }

        if ($this->created_at === null) {
            $this->created_at = date('Y-m-d H:i:s');
        }

        parent::save();
    }
}
