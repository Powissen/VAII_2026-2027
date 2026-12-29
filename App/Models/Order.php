<?php

namespace App\Models;

use DateTimeImmutable;
use InvalidArgumentException;
use LogicException;
use Framework\Core\Model;

class Order extends Model
{
    public const TYPE_PURCHASE = 'purchase';
    public const TYPE_SERVICE = 'service';
    public const TYPE_BUYBACK = 'buyback';

    public const STATUS_NEW = 'new';
    public const STATUS_AWAITING_TECHNICIAN = 'awaiting_technician';
    public const STATUS_IN_DIAGNOSTICS = 'in_diagnostics';
    public const STATUS_AWAITING_CUSTOMER = 'awaiting_customer';
    public const STATUS_AWAITING_PAYMENT = 'awaiting_payment';
    public const STATUS_AWAITING_DELIVERY = 'awaiting_delivery';
    public const STATUS_IN_REPAIR = 'in_repair';
    public const STATUS_READY_FOR_PICKUP = 'ready_for_pickup';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_SHIPPED = 'shipped';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLATION_PENDING = 'cancellation_pending';
    public const STATUS_CANCELLED = 'cancelled';

    private const ORDER_TYPE_LABELS = [
        self::TYPE_PURCHASE => 'Nákup zariadenia',
        self::TYPE_SERVICE => 'Servis zariadenia',
        self::TYPE_BUYBACK => 'Výkup zariadenia',
    ];

    private const STATUS_LABELS = [
        self::STATUS_NEW => 'Nová objednávka',
        self::STATUS_AWAITING_TECHNICIAN => 'Doručené do servisu – čaká na technika',
        self::STATUS_IN_DIAGNOSTICS => 'Prebieha diagnostika',
        self::STATUS_AWAITING_CUSTOMER => 'Čaká na schválenie zákazníkom',
        self::STATUS_AWAITING_PAYMENT => 'Čaká na vyplatenie zákazníkovi',
        self::STATUS_AWAITING_DELIVERY => 'Čaká na doručenie do servisu',
        self::STATUS_IN_REPAIR => 'Prebieha oprava',
        self::STATUS_READY_FOR_PICKUP => 'Prebieha doručovanie k zákazníkovi',
        self::STATUS_PROCESSING => 'Spracováva sa',
        self::STATUS_SHIPPED => 'Odoslané',
        self::STATUS_COMPLETED => 'Dokončená objednávka',
        self::STATUS_CANCELLATION_PENDING => 'Čaká na vyriešenie zrušenia',
        self::STATUS_CANCELLED => 'Zrušená objednávka',
    ];

    private const STATUSES_BY_TYPE = [
        self::TYPE_PURCHASE => [
            self::STATUS_NEW,
            self::STATUS_PROCESSING,
            self::STATUS_SHIPPED,
            self::STATUS_COMPLETED,
            self::STATUS_CANCELLED,
        ],
        self::TYPE_SERVICE => [
            self::STATUS_NEW,
            self::STATUS_AWAITING_DELIVERY,
            self::STATUS_AWAITING_TECHNICIAN,
            self::STATUS_IN_DIAGNOSTICS,
            self::STATUS_AWAITING_CUSTOMER,
            self::STATUS_IN_REPAIR,
            self::STATUS_READY_FOR_PICKUP,
            self::STATUS_COMPLETED,
            self::STATUS_CANCELLATION_PENDING,
            self::STATUS_CANCELLED,
        ],
        self::TYPE_BUYBACK => [
            self::STATUS_NEW,
            self::STATUS_AWAITING_TECHNICIAN,
            self::STATUS_IN_DIAGNOSTICS,
            self::STATUS_AWAITING_CUSTOMER,
            self::STATUS_AWAITING_PAYMENT,
            self::STATUS_AWAITING_DELIVERY,
            self::STATUS_READY_FOR_PICKUP,
            self::STATUS_COMPLETED,
            self::STATUS_CANCELLATION_PENDING,
            self::STATUS_CANCELLED,
        ],
    ];

    private const REFERENCE_PREFIXES = [
        self::TYPE_PURCHASE => 'NAK',
        self::TYPE_SERVICE => 'SRV',
        self::TYPE_BUYBACK => 'VYK',
    ];

    protected ?int $id = null;
    protected ?int $user_id = null;
    protected ?string $order_type = null;
    protected string $status = self::STATUS_NEW;
    protected ?string $created_at = null;
    protected ?string $updated_at = null;

    public static function getForUser(int $userId, bool $active): array
    {
        if ($userId < 1) {
            throw new InvalidArgumentException('User ID must be a positive integer.');
        }

        $statusCondition = $active ? 'status NOT IN (?, ?)' : 'status IN (?, ?)';

        return self::getAll(
            'user_id = ? AND ' . $statusCondition,
            [$userId, self::STATUS_COMPLETED, self::STATUS_CANCELLED],
            'created_at DESC'
        );
    }

    public static function getByType(string $orderType): array
    {
        self::assertOrderType($orderType);

        return self::getAll('order_type = ?', [$orderType], 'created_at DESC');
    }

    public static function getByStatus(string $status): array
    {
        if (!in_array($status, self::getAllStatuses(), true)) {
            throw new InvalidArgumentException('Unknown order status.');
        }

        return self::getAll('status = ?', [$status], 'created_at DESC');
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId(): ?int
    {
        return $this->user_id;
    }

    public function getUser(): ?User
    {
        return $this->user_id === null ? null : User::getOne($this->user_id);
    }

    public function getServiceDetails(): ?ServiceOrderDetail
    {
        if ($this->id === null || $this->order_type !== self::TYPE_SERVICE) {
            return null;
        }

        return ServiceOrderDetail::getForOrder($this->id);
    }

    public function getBuybackDetails(): ?BuybackOrderDetail
    {
        if ($this->id === null || $this->order_type !== self::TYPE_BUYBACK) {
            return null;
        }

        return BuybackOrderDetail::getForOrder($this->id);
    }

    public function getOrderType(): ?string
    {
        return $this->order_type;
    }

    public function getOrderTypeLabel(): string
    {
        return self::ORDER_TYPE_LABELS[$this->order_type] ?? 'Objednávka';
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getStatusLabel(): string
    {
        return self::getStatusLabelFor($this->status);
    }

    public static function getStatusLabelFor(string $status): string
    {
        return self::STATUS_LABELS[$status] ?? 'Neznámy stav';
    }

    public function getCreatedAt(): ?string
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updated_at;
    }

    public function getReferenceCode(): ?string
    {
        if ($this->id === null || $this->order_type === null || $this->created_at === null) {
            return null;
        }

        $prefix = self::REFERENCE_PREFIXES[$this->order_type] ?? null;
        if ($prefix === null) {
            return null;
        }

        $year = (new DateTimeImmutable($this->created_at))->format('y');

        return sprintf('%s-%03d-%s', $prefix, $this->id, $year);
    }

    public function setUserId(int $userId): self
    {
        if ($userId < 1) {
            throw new InvalidArgumentException('User ID must be a positive integer.');
        }

        $this->user_id = $userId;
        return $this;
    }

    public function setOrderType(string $orderType): self
    {
        self::assertOrderType($orderType);

        if (!in_array($this->status, self::STATUSES_BY_TYPE[$orderType], true)) {
            throw new InvalidArgumentException('The current status is not valid for this order type.');
        }

        $this->order_type = $orderType;
        return $this;
    }

    public function setStatus(string $status): self
    {
        if (!in_array($status, self::getAllStatuses(), true)) {
            throw new InvalidArgumentException('Unknown order status.');
        }

        if ($this->order_type !== null
            && !in_array($status, self::STATUSES_BY_TYPE[$this->order_type], true)
        ) {
            throw new InvalidArgumentException('The status is not valid for this order type.');
        }

        $this->status = $status;
        return $this;
    }

    public function setCreatedAt(?string $createdAt): self
    {
        $this->created_at = $createdAt;
        return $this;
    }

    public function save(): void
    {
        if ($this->user_id === null) {
            throw new LogicException('An order must belong to a user.');
        }

        if ($this->order_type === null) {
            throw new LogicException('An order type must be set before saving.');
        }

        if (!in_array($this->status, self::STATUSES_BY_TYPE[$this->order_type], true)) {
            throw new LogicException('The order status is not valid for its type.');
        }

        $now = (new DateTimeImmutable())->format('Y-m-d H:i:s');
        if ($this->created_at === null) {
            $this->created_at = $now;
        }
        $this->updated_at = $now;

        parent::save();
    }

    private static function assertOrderType(string $orderType): void
    {
        if (!array_key_exists($orderType, self::STATUSES_BY_TYPE)) {
            throw new InvalidArgumentException('Unknown order type.');
        }
    }

    private static function getAllStatuses(): array
    {
        $statuses = [];
        foreach (self::STATUSES_BY_TYPE as $typeStatuses) {
            $statuses = array_merge($statuses, $typeStatuses);
        }

        return array_values(array_unique($statuses));
    }
}