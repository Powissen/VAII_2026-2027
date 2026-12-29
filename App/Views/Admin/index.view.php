<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Order[] $activeOrders */
/** @var \App\Models\Order[] $closedOrders */
/** @var array<int, \App\Models\ServiceOrderDetail|\App\Models\BuybackOrderDetail|\App\Models\PurchaseOrderDetail> $orderDetailsById */
/** @var array<int, \App\Models\OrderOffer[]> $offersByOrderId */
/** @var array<int, \App\Models\User> $usersById */
?>

<div class="container-fluid py-6 px-4 lg:px-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-darkpurple text-white rounded-3xl px-6 py-5">
        <div>
            <p class="text-vibrantgreen text-2xl lg:text-3xl font-bold">Admin rozhranie</p>
            <p class="mt-1">Vitajte, <strong><?= e($user->getName()) ?></strong>!</p>
        </div>

        <a href="<?= $link->url('category.index') ?>"
           class="bg-lightgreen text-white font-bold rounded-xl px-4 py-2 w-fit">
            Editácia sortimentu
        </a>
    </div>

    <div class="mt-6">
        <p class="text-xl font-bold mb-3">Nevybavené objednávky (<?= count($activeOrders) ?>)</p>

        <?php foreach ($activeOrders as $order) : ?>
            <?php
            $orderId = $order->getId();
            $details = $orderId === null ? null : ($orderDetailsById[$orderId] ?? null);
            $orderOffers = $orderId === null ? [] : ($offersByOrderId[$orderId] ?? []);
            $offer = $orderOffers[0] ?? null;
            $userId = $order->getUserId();
            $customer = $userId === null ? null : ($usersById[$userId] ?? null);
            $isServiceOrBuyback = in_array($order->getOrderType(), [\App\Models\Order::TYPE_SERVICE, \App\Models\Order::TYPE_BUYBACK], true);
            ?>

            <article class="bg-white border border-darkpurple rounded-2xl p-4 my-3">
                <div class="flex flex-col lg:flex-row lg:items-center gap-2">
                    <p class="lg:flex-1 text-xl font-bold"><?= e($order->getOrderTypeLabel()) ?></p>
                    <span class="w-fit px-3 py-0.5 text-sm text-orange-500 bg-orange-100 border border-orange-400 rounded-2xl">
                        <?= e($order->getStatusLabel()) ?>
                    </span>
                    <p class="lg:flex-1 lg:text-right font-medium">
                        ID: #<?= e($order->getReferenceCode() ?? '') ?>
                    </p>
                </div>

                <div class="w-full my-2 h-0.5 bg-darkpurple"></div>

                <?php if ($details instanceof \App\Models\ServiceOrderDetail) : ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-500">Zariadenie:</p>
                            <p><?= e($details->getDeviceName() ?? '') ?></p>
                        </div>
                        <div>
                            <p class="text-gray-500">Popis problému:</p>
                            <p><?= e($details->getProblemDescription() ?? '') ?></p>
                        </div>
                    </div>
                <?php elseif ($details instanceof \App\Models\BuybackOrderDetail) : ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-500">Zariadenie:</p>
                            <p><?= e($details->getDeviceName() ?? '') ?></p>
                        </div>
                        <div>
                            <p class="text-gray-500">Informácie o výkupe:</p>
                            <p><?= e($details->getDeviceDescription() ?? '') ?></p>
                        </div>
                    </div>
                <?php elseif ($details instanceof \App\Models\PurchaseOrderDetail) : ?>
                    <div class="flex justify-between">
                        <div>
                            <p class="text-gray-500">Zariadenie:</p>
                            <p><?= e($details->getProductName() ?? '') ?></p>
                        </div>
                        <p class="text-xl font-bold"><?= number_format((float) $details->getUnitPrice(), 2, ',', ' ') ?> €</p>
                    </div>
                <?php endif; ?>

                <details class="mt-3 border border-gray-300 rounded-xl">
                    <summary class="px-4 py-2 font-bold cursor-pointer">
                        Údaje zákazníka pre odoslanie
                    </summary>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 px-4 pb-4 text-sm">
                        <p><strong>Meno a priezvisko:</strong> <?= e($customer?->getFullName() ?? 'Nevyplnené') ?></p>
                        <p><strong>Telefón:</strong> <?= e($customer?->getPhone() ?? 'Nevyplnené') ?></p>
                        <p><strong>E-mail:</strong> <?= e($customer?->getEmail() ?? 'Nevyplnený') ?></p>
                        <p><strong>Ulica a číslo:</strong> <?= e($customer?->getStreet() ?? 'Nevyplnené') ?></p>
                        <p><strong>PSČ a mesto:</strong>
                            <?= e(trim(($customer?->getZip() ?? '') . ' ' . ($customer?->getCity() ?? '')) ?: 'Nevyplnené') ?>
                        </p>
                        <p><strong>Štát:</strong> <?= e($customer?->getCountry() ?? 'Nevyplnený') ?></p>
                        <?php if ($customer !== null && $customer->getCompanyInfo() !== null) : ?>
                            <p><strong>Firemné údaje:</strong> <?= e($customer->getCompanyInfo()) ?></p>
                        <?php endif; ?>
                    </div>
                </details>

                <?php if ($offer !== null) : ?>
                    <div class="mt-3 p-3 bg-gray-100 rounded-xl flex justify-between items-center">
                        <p class="text-sm">
                            <strong>Ponuka (<?= e($offer->getStatusLabel()) ?>):</strong>
                            <?= e($offer->getDescription() ?? '') ?>
                        </p>
                        <p class="font-bold text-lightgreen ml-4">
                            <?= number_format((float) $offer->getAmount(), 2, ',', ' ') ?> €
                        </p>
                    </div>
                <?php endif; ?>
                <?php if (count($orderOffers) > 1) : ?>
                    <details class="mt-2 border border-gray-300 rounded-xl">
                        <summary class="px-4 py-2 font-bold cursor-pointer">Predchádzajúce cenové ponuky</summary>
                        <div class="space-y-2 px-4 pb-4">
                            <?php foreach (array_slice($orderOffers, 1) as $oldOffer) : ?>
                                <div class="flex flex-col gap-1 border-t border-gray-200 pt-2 sm:flex-row sm:justify-between">
                                    <p class="text-sm">
                                        <strong><?= e($oldOffer->getStatusLabel()) ?>:</strong>
                                        <?= e($oldOffer->getDescription() ?? '') ?>
                                    </p>
                                    <p class="font-bold">
                                        <?= number_format((float) $oldOffer->getAmount(), 2, ',', ' ') ?> €
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </details>
                <?php endif; ?>

                <div class="mt-4 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <div class="flex flex-wrap gap-2">
                        <?php if ($order->getStatus() === \App\Models\Order::STATUS_CANCELLATION_PENDING) : ?>
                            <form method="post" action="<?= $link->url('admin.confirmCancellationResolved') ?>">
                                <input type="hidden" name="order_id" value="<?= (int) $orderId ?>">
                                <button type="submit" class="bg-vibrantgreen text-white px-4 py-1.5 rounded-xl font-bold cursor-pointer">
                                    Potvrdiť vyriešenie a uzavrieť
                                </button>
                            </form>
                        <?php endif; ?>
                        <?php if ($isServiceOrBuyback && $order->getStatus() === \App\Models\Order::STATUS_AWAITING_DELIVERY) : ?>
                            <form method="post" action="<?= $link->url('admin.confirmDelivery') ?>">
                                <input type="hidden" name="order_id" value="<?= (int) $orderId ?>">
                                <button type="submit" class="bg-vibrantgreen text-white px-4 py-1.5 rounded-xl font-bold cursor-pointer">
                                    Potvrdiť prijatie do servisu
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>

                    <form method="post" action="<?= $link->url('admin.updateStatus') ?>" class="flex gap-2">
                        <input type="hidden" name="order_id" value="<?= (int) $orderId ?>">
                        <select name="status" required class="border border-gray-300 rounded-xl px-3 py-1.5">
                            <?php if ($order->getOrderType() === \App\Models\Order::TYPE_PURCHASE) : ?>
                                <?php $statuses = ['new', 'processing', 'shipped', 'completed', 'cancelled']; ?>
                            <?php elseif ($order->getOrderType() === \App\Models\Order::TYPE_SERVICE) : ?>
                                <?php $statuses = ['new', 'awaiting_delivery', 'awaiting_technician', 'in_diagnostics', 'awaiting_customer', 'in_repair', 'ready_for_pickup', 'completed', 'cancelled']; ?>
                            <?php else : ?>
                                <?php $statuses = ['new', 'awaiting_delivery', 'awaiting_technician', 'in_diagnostics', 'awaiting_customer', 'awaiting_payment', 'completed', 'cancelled']; ?>
                            <?php endif; ?>

                            <?php if ($order->getStatus() === \App\Models\Order::STATUS_CANCELLATION_PENDING) : ?>
                                <option value="" selected disabled><?= e($order->getStatusLabel()) ?></option>
                            <?php endif; ?>
                            <?php foreach ($statuses as $st) : ?>
                                <option value="<?= $st ?>" <?= $order->getStatus() === $st ? 'selected' : '' ?>>
                                    <?= e(\App\Models\Order::getStatusLabelFor($st)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="bg-darkpurple text-white px-4 py-1.5 rounded-xl">
                            Zmeniť stav
                        </button>
                    </form>
                </div>

                <?php if (
                    $isServiceOrBuyback
                    && in_array($order->getStatus(), [
                        \App\Models\Order::STATUS_AWAITING_TECHNICIAN,
                        \App\Models\Order::STATUS_AWAITING_CUSTOMER,
                    ], true)
                ) : ?>
                    <form method="post" action="<?= $link->url('admin.sendOffer') ?>" class="mt-3 p-3 bg-gray-200 rounded-2xl flex flex-col md:flex-row gap-2">
                        <input type="hidden" name="order_id" value="<?= (int) $orderId ?>">
                        <input type="number" step="0.01" min="0.01" name="amount" placeholder="Suma (€)" required
                               class="bg-white border border-gray-300 rounded-xl px-3 py-1.5 md:w-36">
                        <input type="text" name="description" placeholder="Popis cenovej ponuky" required
                               class="bg-white border border-gray-300 rounded-xl px-3 py-1.5 flex-1">
                        <button type="submit" class="bg-lightgreen text-white px-4 py-1.5 rounded-xl font-bold cursor-pointer">
                            Odoslať ponuku
                        </button>
                    </form>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>

    <details class="mt-8 w-full">
        <summary class="cursor-pointer rounded-xl bg-darkpurple px-5 py-3 font-bold text-white">
            Vybavené a uzavreté zrušené objednávky (<?= count($closedOrders) ?>)
        </summary>
        <div class="mt-3 space-y-2">
            <?php if ($closedOrders === []) : ?>
                <p class="rounded-xl bg-white px-4 py-3 text-gray-500">Zatiaľ tu nie sú žiadne uzavreté objednávky.</p>
            <?php endif; ?>
            <?php foreach ($closedOrders as $closedOrder) : ?>
                <?php
                $closedUserId = $closedOrder->getUserId();
                $closedCustomer = $closedUserId === null ? null : ($usersById[$closedUserId] ?? null);
                $isCompleted = $closedOrder->getStatus() === \App\Models\Order::STATUS_COMPLETED;
                ?>
                <article class="flex flex-col gap-1 rounded-xl border border-gray-300 bg-white px-4 py-3 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="font-bold"><?= e($closedOrder->getOrderTypeLabel()) ?> · #<?= e($closedOrder->getReferenceCode() ?? '') ?></p>
                        <p class="text-sm text-gray-500">
                            Zákazník: <?= e($closedCustomer?->getFullName() ?? $closedCustomer?->getEmail() ?? 'Neznámy') ?>
                        </p>
                    </div>
                    <span class="w-fit rounded-2xl border px-3 py-0.5 text-sm <?= $isCompleted ? 'border-green-400 bg-green-100 text-green-700' : 'border-red-400 bg-red-100 text-red-700' ?>">
                        <?= e($closedOrder->getStatusLabel()) ?>
                    </span>
                </article>
            <?php endforeach; ?>
        </div>
    </details>
</div>