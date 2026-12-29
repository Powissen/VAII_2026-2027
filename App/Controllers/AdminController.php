<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\DB\Connection;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

use App\Models\BuybackOrderDetail;
use App\Models\Order;
use App\Models\OrderOffer;
use App\Models\PurchaseOrderDetail;
use App\Models\ServiceOrderDetail;
use App\Models\User;
use Throwable;

class AdminController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn() && $this->user->isAdmin();
    }


    public function index(Request $request): Response
    {
        $orders = Order::getAll(null, [], 'created_at DESC');
        $closedOrders = [];
        $activeOrders = [];
        foreach ($orders as $order) {
            if (in_array($order->getStatus(), [Order::STATUS_COMPLETED, Order::STATUS_CANCELLED], true)) {
                $closedOrders[] = $order;
            } else {
                $activeOrders[] = $order;
            }
        }

        $userIds = [];
        foreach ($orders as $order) {
            $userId = $order->getUserId();
            if ($userId !== null) {
                $userIds[$userId] = $userId;
            }
        }

        $usersById = [];
        if ($userIds !== []) {
            $placeholders = implode(', ', array_fill(0, count($userIds), '?'));
            foreach (User::getAll('id IN (' . $placeholders . ')', array_values($userIds)) as $customer) {
                $userId = $customer->getId();
                if ($userId !== null) {
                    $usersById[$userId] = $customer;
                }
            }
        }

        $details = array_merge(
            ServiceOrderDetail::getAll(),
            BuybackOrderDetail::getAll(),
            PurchaseOrderDetail::getAll()
        );

        $orderDetailsById = [];
        foreach ($details as $detail) {
            $orderId = $detail->getOrderId();
            if ($orderId !== null) {
                $orderDetailsById[$orderId] = $detail;
            }
        }

        $offersByOrderId = [];
        foreach (OrderOffer::getAll(null, [], 'created_at DESC, id DESC') as $offer) {
            $orderId = $offer->getOrderId();
            if ($orderId !== null) {
                $offersByOrderId[$orderId][] = $offer;
            }
        }

        return $this->html(compact('activeOrders', 'closedOrders', 'orderDetailsById', 'offersByOrderId', 'usersById'));
    }

    public function confirmDelivery(Request $request): Response
    {
        $orderId = (int) ($request->value('order_id') ?? 0);
        $order = Order::getOne($orderId);

        if ($order !== null) {
            $order->setStatus(Order::STATUS_AWAITING_TECHNICIAN);
            $order->save();
        }

        return $this->redirect($this->url('admin.index'));
    }

    public function updateStatus(Request $request): Response
    {
        $orderId = (int) ($request->value('order_id') ?? 0);
        $status = (string) ($request->value('status') ?? '');
        $order = Order::getOne($orderId);

        if ($order !== null
            && $status !== ''
            && !in_array($status, [Order::STATUS_CANCELLATION_PENDING, Order::STATUS_CANCELLED], true)
        ) {
            $order->setStatus($status);
            $order->save();
        }

        return $this->redirect($this->url('admin.index'));
    }

    public function confirmCancellationResolved(Request $request): Response
    {
        $orderId = (int) ($request->value('order_id') ?? 0);
        $order = Order::getOne($orderId);

        if ($order !== null && $order->getStatus() === Order::STATUS_CANCELLATION_PENDING) {
            $order->setStatus(Order::STATUS_CANCELLED);
            $order->save();
        }

        return $this->redirect($this->url('admin.index'));
    }

    public function sendOffer(Request $request): Response
    {
        $orderId = (int) ($request->value('order_id') ?? 0);
        $amount = (string) ($request->value('amount') ?? '');
        $description = trim((string) ($request->value('description') ?? ''));
        $order = Order::getOne($orderId);

        $canSendOffer = $order !== null
            && in_array($order->getOrderType(), [Order::TYPE_SERVICE, Order::TYPE_BUYBACK], true)
            && in_array($order->getStatus(), [
                Order::STATUS_AWAITING_TECHNICIAN,
                Order::STATUS_IN_DIAGNOSTICS,
                Order::STATUS_AWAITING_CUSTOMER,
            ], true)
            && preg_match('/^\d+(?:\.\d{1,2})?$/', $amount) === 1
            && (float) $amount > 0
            && $description !== '';

        if ($canSendOffer) {
            $connection = Connection::getInstance();
            $pendingOffers = OrderOffer::getAll(
                'order_id = ? AND status = ?',
                [$orderId, OrderOffer::STATUS_PENDING]
            );

            $connection->beginTransaction();
            try {
                $offer = new OrderOffer();
                $offer->setOrderId($orderId);
                $offer->setAmount($amount);
                $offer->setDescription($description);
                $offer->setStatus(OrderOffer::STATUS_PENDING);
                $offer->save();

                foreach ($pendingOffers as $oldOffer) {
                    $oldOffer->setStatus(OrderOffer::STATUS_WITHDRAWN);
                    $oldOffer->save();
                }

                $order->setStatus(Order::STATUS_AWAITING_CUSTOMER);
                $order->save();

                $connection->commit();
            } catch (Throwable $exception) {
                if ($connection->inTransaction()) {
                    $connection->rollBack();
                }
                throw $exception;
            }
        }

        return $this->redirect($this->url('admin.index'));
    }
}