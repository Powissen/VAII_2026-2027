<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Order[] $orders */
/** @var array<int, \App\Models\ServiceOrderDetail|\App\Models\BuybackOrderDetail|\App\Models\PurchaseOrderDetail> $orderDetailsById */
?>

<main class="customer-panel-layout flex flex-col lg:flex-row">

    <?php require __DIR__ . '/panel_sidebar.view.php'; ?>

    <!-- Main panel -->
    <section class="customer-panel-content flex flex-col items-center w-full lg:w-3/4">

        <div class="flex flex-col w-11/12 lg:w-3/4 mt-8 items-center justify-center bg-darkpurple rounded-3xl">
            <p class="my-4 text-vibrantgreen text-3xl lg:text-5xl font-bold">História objednávok</p>
        </div>

        <!-- Order section -->
        <div class="w-3/4">
            <div class="flex justify-center w-full lg:w-3/6 mt-8 py-2 bg-darkpurple rounded-2xl">
                <p class="text-white text-lg lg:text-2xl font-bold"><?= count($orders) ?> ukončené objednávky:</p>
            </div>

            <?php foreach ($orders as $order) : ?>
                <?php
                    $details = $order->getId() === null ? null : ($orderDetailsById[$order->getId()] ?? null); 
                ?>
                    <div class="w-full h-min my-3 px-4 py-3 bg-white border border-darkpurple rounded-2xl">
                        <div class="flex flex-col lg:flex-row lg:items-center gap-y-2">
                            <p class="lg:flex-1 text-xl lg:text-2xl font-bold">
                                <?= htmlspecialchars($order->getOrderTypeLabel(), ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <p class="w-fit px-3 text-sm lg:text-base font-medium border rounded-2xl <?= $order->getStatus() === \App\Models\Order::STATUS_COMPLETED 
                                ? 'text-green-400 bg-green-200/50 border-green-400' 
                                : 'text-red-400 bg-red-200/50 border-red-400' ?>">
                                <?= htmlspecialchars($order->getStatusLabel(), ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <p class="lg:flex-1 lg:text-right text-lg xl:text-2xl font-medium">
                                ID: #<?= htmlspecialchars($order->getReferenceCode() ?? '', ENT_QUOTES, 'UTF-8') ?>
                            </p>
                        </div>

                        <div class="w-full my-2 h-0.5 bg-darkpurple"></div>

                        <?php if ($details instanceof \App\Models\ServiceOrderDetail) : ?>
                            <div class="flex flex-col md:flex-row gap-y-3 md:gap-x-6">
                                <div class="md:w-1/2">
                                    <p class="text-gray-500">Zariadenie:</p>
                                    <p><?= htmlspecialchars($details->getDeviceName() ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                                </div>
                                <div class="md:w-1/2">
                                    <p class="text-gray-500">Popis problému:</p>
                                    <p><?= htmlspecialchars($details->getProblemDescription() ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                                </div>
                            </div>
                        <?php elseif ($details instanceof \App\Models\BuybackOrderDetail) : ?>
                            <div class="flex flex-col md:flex-row gap-y-3 md:gap-x-6">
                                <div class="md:w-1/2">
                                    <p class="text-gray-500">Zariadenie:</p>
                                    <p><?= htmlspecialchars($details->getDeviceName() ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                                </div>
                                <div class="md:w-1/2">
                                    <p class="text-gray-500">Informácie o výkupe:</p>
                                    <p><?= htmlspecialchars($details->getDeviceDescription() ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                                </div>
                            </div>
                        <?php elseif ($details instanceof \App\Models\PurchaseOrderDetail) : ?>
                            <div class="flex flex-col sm:flex-row sm:justify-between gap-y-2">
                                <div>
                                    <p class="text-gray-500">Zariadenie:</p>
                                    <p><?= htmlspecialchars($details->getProductName() ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                                </div>
                                <div class="sm:text-right">
                                    <p class="text-gray-500">Cena:</p>
                                    <p class="text-xl font-bold">
                                        <?= number_format((float) $details->getUnitPrice(), 2, ',', ' ') ?> €
                                    </p>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="flex flex-col md:flex-row md:justify-center my-3 gap-y-2 md:gap-y-0 md:gap-x-4 lg:gap-x-12">     
                            <?php if ($order->getStatus() !== \App\Models\Order::STATUS_CANCELLED) : ?>
                                <button class="text-white bg-vibrantgreen px-6 py-2 md:py-1 rounded-xl opacity-50 cursor-not-allowed" disabled>Stiahnuť doklad</button>
                            <?php endif; ?>

                            <button class="text-white bg-red-500 px-6 py-2 md:py-1 rounded-xl opacity-50 cursor-not-allowed">Reklamovať objednávku</button>
                        </div>
                    </div>
            <?php endforeach; ?>

        </div>
    </section>
</main>