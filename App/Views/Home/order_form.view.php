<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\User $customer */
/** @var string $csrfToken */
/** @var string|null $error */
/** @var array<string, string> $form */
/** @var bool $canCreateOrder */
?>

<main class="customer-panel-layout flex flex-col lg:flex-row">
    <?php require __DIR__ . '/panel_sidebar.view.php'; ?>

    <section class="customer-panel-content flex w-full flex-col items-center lg:w-3/4">
        <div class="mt-8 w-11/12 rounded-3xl bg-darkpurple px-6 py-5 text-center lg:w-3/4">
            <h1 class="text-3xl font-bold text-vibrantgreen lg:text-5xl">Objednať servis alebo výkup</h1>
            <p class="mt-3 text-white">Vyplň údaje o zariadení. Servis sa najskôr skontroluje a následne ti pošleme cenovú ponuku.</p>
        </div>

        <div class="my-6 w-11/12 rounded-2xl border border-gray-300 bg-white p-4 lg:w-3/4">
            <h2 class="font-bold">Kontaktné a vyzdvihovacie údaje</h2>
            <p class="mt-1 text-sm text-gray-600">
                Použijú sa údaje uložené v tvojom profile:
                <?= e($customer->getFullName() ?? $customer->getName()) ?>,
                <?= e($customer->getPhone() ?: 'telefón nevyplnený') ?>,
                <?= e($customer->getEmail() ?: 'e-mail nevyplnený') ?>.
                <?php
                $address = trim(implode(', ', array_filter([
                    $customer->getStreet(),
                    trim(($customer->getZip() ?? '') . ' ' . ($customer->getCity() ?? '')),
                    $customer->getCountry(),
                ])));
                ?>
                Adresa: <?= e($address !== '' ? $address : 'nevyplnená') ?>.
                <a href="<?= $link->url('home.panel_settings') ?>" class="font-bold text-lightgreen underline">
                    Upraviť profil a adresu
                </a>
            </p>
        </div>

        <?php if ($error !== null) : ?>
            <p role="alert" class="mb-4 w-11/12 rounded-xl border border-red-400 bg-red-100 px-4 py-3 text-red-800 lg:w-3/4">
                <?= e($error) ?>
            </p>
        <?php endif; ?>

        <?php if ($canCreateOrder) : ?>
            <form method="post" action="<?= $link->url('home.createOrder') ?>"
                  class="mb-8 flex w-11/12 flex-col gap-4 rounded-2xl border border-darkpurple bg-white p-5 m-2 lg:w-3/4">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

            <div>
                <label for="order_type" class="mb-1 block font-bold">Čo potrebuješ?</label>
                <select id="order_type" name="order_type" required class="w-full rounded-xl border border-gray-300 px-3 py-2">
                    <option value="<?= \App\Models\Order::TYPE_SERVICE ?>" <?= $form['order_type'] === \App\Models\Order::TYPE_SERVICE ? 'selected' : '' ?>>
                        Servis zariadenia
                    </option>
                    <option value="<?= \App\Models\Order::TYPE_BUYBACK ?>" <?= $form['order_type'] === \App\Models\Order::TYPE_BUYBACK ? 'selected' : '' ?>>
                        Výkup zariadenia
                    </option>
                </select>
            </div>

            <div>
                <label for="device_name" class="mb-1 block font-bold">Zariadenie a model</label>
                <input id="device_name" name="device_name" type="text" required minlength="2" maxlength="100"
                       value="<?= e($form['device_name']) ?>" placeholder="Napr. Lenovo ThinkPad T480"
                       class="w-full rounded-xl border border-gray-300 px-3 py-2">
            </div>

            <div>
                <label for="description" class="mb-1 block font-bold">Opis problému alebo stavu zariadenia</label>
                <textarea id="description" name="description" required minlength="10" maxlength="5000" rows="5"
                          placeholder="Pri servise opíš poruchu a jej prejavy. Pri výkupe opíš stav zariadenia, príslušenstvo a známe poškodenia."
                          class="w-full rounded-xl border border-gray-300 px-3 py-2"><?= e($form['description']) ?></textarea>
                <p class="mt-1 text-sm text-gray-500">Zadaj 10 až 5000 znakov.</p>
            </div>

            <div>
                <label for="pickup_at" class="mb-1 block font-bold">Preferovaný termín vyzdvihnutia (voliteľné)</label>
                <input id="pickup_at" name="pickup_at" type="datetime-local" min="<?= e(date('Y-m-d\TH:i')) ?>"
                       value="<?= e($form['pickup_at']) ?>"
                       class="w-full rounded-xl border border-gray-300 px-3 py-2">
            </div>

            <p class="text-sm text-gray-600">
                Odoslaním vytvoríš požiadavku. Termín vyzdvihnutia je preferovaný; servis ho ešte potvrdí.
            </p>

            <div class="flex flex-col gap-3 sm:flex-row">
                <button type="submit" class="rounded-xl bg-lightgreen px-5 py-2 font-bold text-white">
                    Odoslať požiadavku
                </button>
                <a href="<?= $link->url('home.panel_orders') ?>" class="rounded-xl bg-darkpurple px-5 py-2 text-center font-bold text-white">
                    Späť na objednávky
                </a>
            </div>
            </form>
        <?php endif; ?>
    </section>
</main>
