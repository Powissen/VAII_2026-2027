<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Order[] $orders */
/** @var array<int, \App\Models\ServiceOrderDetail|\App\Models\BuybackOrderDetail|\App\Models\PurchaseOrderDetail> $orderDetailsById */
/** @var array<int, \App\Models\OrderOffer> $offersByOrderId */
/** @var array<string, int> $stats */
?>

<main class="customer-panel-layout flex flex-col lg:flex-row">

    <?php require __DIR__ . '/panel_sidebar.view.php'; ?>

    <!-- Main panel -->
    <section class="customer-panel-content flex flex-col items-center w-full lg:w-3/4">

        <div class="flex flex-col w-11/12 lg:w-3/4 h-36 mt-8 items-center justify-center bg-darkpurple rounded-3xl">
            <p class="mt-2 text-vibrantgreen text-3xl lg:text-5xl font-bold">Zákaznícky portál</p>
            <p class="mt-4 mb-2 text-white text-xl lg:text-3xl text-center font-bold">Vitajte späť, <?= $user->getName() ?>!</p>
        </div>

        <a href="<?= $link->url('home.order_form') ?>"
           class="py-2 px-6 lg:px-20 mt-6 text-white text-xl lg:text-3xl font-bold bg-lightgreen rounded-3xl">
            Objednať servis/výkup
        </a>

        <div class="w-3/4">
            <div class="flex justify-center w-full lg:w-3/6 mt-8 py-2 bg-darkpurple rounded-2xl">
                <p class="text-white text-lg lg:text-2xl font-bold">
                    <?= count($orders) ?> aktívne objednávky:
                </p>
            </div>

            <?php if ($orders === []) : ?>
                <p class="my-6 text-center text-gray-500">Momentálne nemáte aktívne objednávky.</p>
            <?php endif; ?>

            <?php foreach ($orders as $order) : ?>
                <?php
                $orderId = $order->getId();
                $details = $orderId === null ? null : ($orderDetailsById[$orderId] ?? null);
                $offer = $orderId === null ? null : ($offersByOrderId[$orderId] ?? null);
                ?>

                <article class="w-full h-min my-3 px-4 py-3 bg-white border border-darkpurple rounded-2xl">
                    <div class="flex flex-col lg:flex-row lg:items-center gap-y-2">
                        <p class="lg:flex-1 text-xl lg:text-2xl font-bold">
                            <?= htmlspecialchars($order->getOrderTypeLabel(), ENT_QUOTES, 'UTF-8') ?>
                        </p>
                        <p class="w-fit px-3 text-sm lg:text-base text-orange-400 font-medium bg-orange-200/50 border border-orange-400 rounded-2xl">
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

                    <?php if (in_array($order->getOrderType(), [\App\Models\Order::TYPE_SERVICE, \App\Models\Order::TYPE_BUYBACK], true)) : ?>
                        <?php if ($order->getStatus() === \App\Models\Order::STATUS_CANCELLATION_PENDING) : ?>
                            <p class="mt-3 text-orange-700">
                                Požiadavka na zrušenie čaká na potvrdenie.
                            </p>
                        <?php elseif ($order->getStatus() === \App\Models\Order::STATUS_AWAITING_DELIVERY) : ?>
                            <div class="flex flex-col md:flex-row md:justify-center my-3 gap-y-2 md:gap-y-0 md:gap-x-4 lg:gap-x-12">
                                <button type="button" disabled class="text-white bg-darkpurple px-6 py-2 md:py-1 rounded-xl opacity-50 cursor-not-allowed">
                                    Zmeniť termín vyzdvihnutia
                                </button>
                                <button type="button" disabled title="Štítok zatiaľ nie je dostupný" class="text-white bg-vibrantgreen px-6 py-2 md:py-1 rounded-xl opacity-50 cursor-not-allowed">
                                    Stiahnuť prepravný štítok
                                </button>
                                <form method="post" action="<?= $link->url('home.cancelOrder') ?>">
                                    <input type="hidden" name="order_id" value="<?= (int) $orderId ?>">
                                    <button type="submit" class="text-white bg-red-500 px-6 py-2 md:py-1 rounded-xl cursor-pointer">
                                        Zrušiť <?= $order->getOrderType() === \App\Models\Order::TYPE_SERVICE ? 'servis' : 'výkup' ?>
                                    </button>
                                </form>
                            </div>
                        <?php elseif (in_array($order->getStatus(), [\App\Models\Order::STATUS_AWAITING_TECHNICIAN, \App\Models\Order::STATUS_IN_DIAGNOSTICS], true)) : ?>
                            <div class="flex justify-center my-3">
                                <form method="POST" action="<?= $link->url('home.cancelOrder') ?>">
                                    <input type="hidden" name="order_id" value="<?= (int) $orderId ?>">
                                    <button type="submit" class="text-white bg-red-500 px-6 py-2 md:py-1 rounded-xl cursor-pointer">
                                        Zrušiť objednávku
                                    </button>
                                </form>
                            </div>
                        <?php elseif ($order->getStatus() === \App\Models\Order::STATUS_AWAITING_CUSTOMER) : ?>
                            <?php if ($offer !== null && $offer->getStatus() === \App\Models\OrderOffer::STATUS_PENDING) : ?>
                                <div class="flex flex-col lg:flex-row lg:items-center w-full mt-3 px-4 py-3 gap-y-3 lg:gap-x-4 bg-gray-300 border border-darkpurple rounded-2xl">
                                    <div class="lg:flex-1">
                                        <p class="text-lg font-medium">Cenová ponuka:</p>
                                        <div class="flex flex-col sm:flex-row sm:items-center sm:gap-x-2">
                                            <p><?= htmlspecialchars($offer->getDescription() ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                                            <p class="text-xl text-lightgreen font-medium">
                                                <?= number_format((float) $offer->getAmount(), 2, ',', ' ') ?> €
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex flex-col sm:flex-row gap-y-2 sm:gap-x-4">
                                        <form method="POST" action="<?= $link->url('home.acceptPriceOffer') ?>">
                                            <input type="hidden" name="offer_id" value="<?= $offer->getId() ?>">
                                            <button type="submit" class="bg-vibrantgreen px-4 py-2 lg:py-1 text-white text-lg font-bold rounded-2xl cursor-pointer">
                                                Prijať ponuku
                                            </button>
                                        </form>

                                        <form method="POST" action="<?= $link->url('home.rejectPriceOffer') ?>">
                                            <input type="hidden" name="offer_id" value="<?= $offer->getId() ?>">
                                            <button type="submit" class="bg-red-500 px-4 py-2 lg:py-1 text-white text-lg font-bold rounded-2xl cursor-pointer">
                                                Odmietnuť ponuku
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php else : ?>
                                <p class="mt-3 text-gray-600">Cenová ponuka zatiaľ nie je dostupná.</p>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>

        <!-- Stats -->
        <div class="flex justify-around w-3/4 h-min mt-4 bg-gray-200 rounded-t-xl">
            <div class="flex flex-col items-center p-4">
                <i class="fa-solid fa-cart-shopping p-1 text-xl lg:text-3xl"></i>
                <p class="flex items-center justify-center h-16 text-sm lg:text-xl text-center font-medium">Dokončené nákupy</p>
                <p class="text-vibrantgreen text-xl lg:text-2xl font-bold"><?= $stats['completedPurchasesCount'] ?></p>
            </div>

            <div class="flex flex-col items-center p-4">
                <i class="fa-solid fa-wallet p-1 text-xl lg:text-3xl"></i>
                <p class="flex items-center justify-center h-16 text-sm lg:text-xl text-center font-medium">Vykúpené zariadenia</p>
                <p class="text-vibrantgreen text-xl lg:text-2xl font-bold"><?= $stats['completedBuybacksCount'] ?></p>
            </div>

            <div class="flex flex-col items-center p-4">
                <i class="fa-solid fa-wrench p-1 text-xl lg:text-3xl"></i>
                <p class="flex items-center justify-center h-16 text-sm lg:text-xl text-center font-medium">Servisované zariadenia</p>
                <p class="text-vibrantgreen text-xl lg:text-2xl font-bold"><?= $stats['completedServicesCount'] ?></p>
            </div>
        </div>
    </section>
</main>