<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var int $points */
/** @var int $level */
/** @var int $nextLevelPoints */
/** @var array<string, mixed> $profile */
/** @var array<string, mixed> $address */
/** @var string|null $error */
/** @var string|null $success */
/** @var string $passwordCsrfToken */
?>

<main class="customer-panel-layout flex flex-col lg:flex-row">

    <?php require __DIR__ . '/panel_sidebar.view.php'; ?>

    <!-- Main panel -->
    <section class="customer-panel-content flex flex-col items-center w-full lg:w-3/4 pb-10">

        <!-- Header banner -->
        <div class="flex flex-col w-11/12 lg:w-5/6 mt-8 px-6 py-6 items-center justify-center bg-darkpurple rounded-3xl text-center">
            <h1 class="text-vibrantgreen text-3xl lg:text-5xl font-bold">
                Profil a nastavenia
            </h1>
            <p class="mt-3 text-white text-base lg:text-xl">
                Spravujte svoje osobné údaje, adresy a nastavenia účtu
            </p>
        </div>

        <?php if ($error !== null) : ?>
            <p class="w-11/12 lg:w-5/6 mt-4 text-red-500 font-bold">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>
        <?php if ($success !== null) : ?>
            <p role="status" class="w-11/12 lg:w-5/6 mt-4 text-green-700 font-bold">
                <?= e($success) ?>
            </p>
        <?php endif; ?>

        <!-- Content grid -->
        <div class="w-11/12 lg:w-5/6 mt-6 flex flex-col gap-6">

            <!-- Top 2-column cards -->
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

                <!-- Osobné údaje -->
                <article class="bg-white border border-darkpurple rounded-2xl p-6 flex flex-col justify-between">
                    <div>
                        <h2 class="text-xl lg:text-2xl font-bold text-darkpurple mb-4">
                            Osobné údaje
                        </h2>

                        <form method="post" action="<?= $link->url('home.panel_settings') ?>" class="space-y-4">
                            <input type="hidden" name="settings_section" value="profile">
                            <div>
                                <label for="profile_full_name" class="block text-sm font-medium text-gray-700 mb-1">
                                    Meno a priezvisko
                                </label>
                                <input
                                    id="profile_full_name"
                                    name="full_name"
                                    type="text"
                                    required
                                    value="<?= htmlspecialchars((string) ($profile['full_name'] ?? ($user->getName() ?? '')), ENT_QUOTES, 'UTF-8') ?>"
                                    placeholder="Ján Novák"
                                    class="w-full px-3.5 py-2 rounded-xl border border-gray-300 text-darkpurple focus:outline-none focus:border-darkpurple"
                                >
                            </div>

                            <div>
                                <label for="profile_email" class="block text-sm font-medium text-gray-700 mb-1">
                                    E-mail
                                </label>
                                <input
                                    id="profile_email"
                                    name="email"
                                    type="email"
                                    value="<?= htmlspecialchars((string) ($profile['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                    placeholder="jan.novak@example.sk"
                                    class="w-full px-3.5 py-2 rounded-xl border border-gray-300 text-darkpurple focus:outline-none focus:border-darkpurple"
                                >
                            </div>

                            <div>
                                <label for="profile_phone" class="block text-sm font-medium text-gray-700 mb-1">
                                    Telefón
                                </label>
                                <input
                                    id="profile_phone"
                                    name="phone"
                                    type="tel"
                                    value="<?= htmlspecialchars((string) ($profile['phone'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                    placeholder="+421 905 123 456"
                                    class="w-full px-3.5 py-2 rounded-xl border border-gray-300 text-darkpurple focus:outline-none focus:border-darkpurple"
                                >
                            </div>

                            <button
                                type="submit"
                                class="w-full mt-2 py-2.5 px-6 rounded-xl bg-lightgreen text-white font-bold text-base lg:text-lg hover:opacity-95 transition"
                            >
                                Upraviť údaje
                            </button>
                        </form>
                    </div>
                </article>

                <!-- Doručovacia a fakturačná adresa -->
                <article class="bg-white border border-darkpurple rounded-2xl p-6 flex flex-col justify-between">
                    <div>
                        <h2 class="text-xl lg:text-2xl font-bold text-darkpurple mb-4">
                            Doručovacia a fakturačná adresa
                        </h2>

                        <?php $countryValue = htmlspecialchars((string) ($address['country'] ?? 'Slovensko'), ENT_QUOTES, 'UTF-8'); ?>

                        <form method="post" action="<?= $link->url('home.panel_settings') ?>" class="space-y-4">
                            <input type="hidden" name="settings_section" value="address">
                            <div>
                                <label for="address_street" class="block text-sm font-medium text-gray-700 mb-1">
                                    Ulica a číslo
                                </label>
                                <input
                                    id="address_street"
                                    name="street"
                                    type="text"
                                    value="<?= htmlspecialchars((string) ($address['street'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                    placeholder="Hlavná 123"
                                    class="w-full px-3.5 py-2 rounded-xl border border-gray-300 text-darkpurple focus:outline-none focus:border-darkpurple"
                                >
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label for="address_city" class="block text-sm font-medium text-gray-700 mb-1">
                                        Mesto
                                    </label>
                                    <input
                                        id="address_city"
                                        name="city"
                                        type="text"
                                        value="<?= htmlspecialchars((string) ($address['city'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                        placeholder="Bratislava"
                                        class="w-full px-3.5 py-2 rounded-xl border border-gray-300 text-darkpurple focus:outline-none focus:border-darkpurple"
                                    >
                                </div>

                                <div>
                                    <label for="address_zip" class="block text-sm font-medium text-gray-700 mb-1">
                                        PSČ
                                    </label>
                                    <input
                                        id="address_zip"
                                        name="zip"
                                        type="text"
                                        value="<?= htmlspecialchars((string) ($address['zip'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                        placeholder="811 01"
                                        class="w-full px-3.5 py-2 rounded-xl border border-gray-300 text-darkpurple focus:outline-none focus:border-darkpurple"
                                    >
                                </div>

                                <div>
                                    <label for="address_country" class="block text-sm font-medium text-gray-700 mb-1">
                                        Štát
                                    </label>
                                    <input
                                        id="address_country"
                                        type="text"
                                        value="<?= $countryValue ?>"
                                        readonly
                                        disabled
                                        aria-disabled="true"
                                        class="w-full px-3.5 py-2 rounded-xl border border-gray-200 bg-gray-100 text-gray-500 cursor-not-allowed"
                                    >
                                    <input type="hidden" name="country" value="<?= $countryValue ?>">
                                </div>
                            </div>

                            <div>
                                <label for="address_company" class="block text-sm font-medium text-gray-700 mb-1">
                                    Firemné údaje (voliteľné)
                                </label>
                                <input
                                    id="address_company"
                                    name="company_info"
                                    type="text"
                                    value="<?= htmlspecialchars((string) ($address['company_info'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                    placeholder="IČO, DIČ"
                                    class="w-full px-3.5 py-2 rounded-xl border border-gray-300 text-darkpurple focus:outline-none focus:border-darkpurple"
                                >
                            </div>

                            <button
                                type="submit"
                                class="w-full mt-2 py-2.5 px-6 rounded-xl bg-lightgreen text-white font-bold text-base lg:text-lg hover:opacity-95 transition"
                            >
                                Upraviť adresu
                            </button>
                        </form>
                    </div>
                </article>
            </div>

            <!-- Bottom 2-column cards -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- Zmena hesla -->
                <article class="bg-white border border-darkpurple rounded-2xl p-6 flex flex-col justify-between">
                    <div>
                        <h2 class="text-lg lg:text-xl font-bold text-darkpurple mb-3">
                            Zmena hesla
                        </h2>

                        <form method="post" action="<?= e($link->url('home.panel_settings')) ?>" class="space-y-3">
                            <input type="hidden" name="settings_section" value="password">
                            <input type="hidden" name="password_csrf_token" value="<?= e($passwordCsrfToken) ?>">
                            <input
                                name="current_password"
                                type="password"
                                required
                                autocomplete="current-password"
                                placeholder="Súčasné heslo"
                                aria-label="Súčasné heslo"
                                class="w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm text-darkpurple focus:outline-none focus:border-darkpurple"
                            >
                            <input
                                name="new_password"
                                type="password"
                                required
                                minlength="8"
                                maxlength="72"
                                autocomplete="new-password"
                                placeholder="Nové heslo"
                                aria-label="Nové heslo"
                                class="w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm text-darkpurple focus:outline-none focus:border-darkpurple"
                            >
                            <input
                                name="confirm_password"
                                type="password"
                                required
                                minlength="8"
                                maxlength="72"
                                autocomplete="new-password"
                                placeholder="Potvrdiť nové heslo"
                                aria-label="Potvrdiť nové heslo"
                                class="w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm text-darkpurple focus:outline-none focus:border-darkpurple"
                            >

                            <button
                                type="submit"
                                class="w-full mt-2 py-2 px-4 rounded-xl bg-gray-400 text-white font-bold text-sm lg:text-base hover:bg-darkpurple transition"
                            >
                                Uložiť nové heslo
                            </button>
                        </form>
                    </div>
                </article>

                <!-- Vernostný program -->
                <?php
                $currentPoints = (int) ($points ?? 145);
                $targetPoints = (int) ($nextLevelPoints ?? 200);
                $remainingPoints = max(0, $targetPoints - $currentPoints);
                $progressPercent = $targetPoints > 0 ? min(100, (int) round(($currentPoints / $targetPoints) * 100)) : 0;
                $currentLevel = (int) ($level ?? 2);
                ?>
                <article class="bg-white border border-darkpurple rounded-2xl p-6 flex flex-col justify-between">
                    <div>
                        <h2 class="text-lg lg:text-xl font-bold text-darkpurple mb-3">
                            Vernostný program
                        </h2>

                        <div class="flex items-baseline justify-between text-sm font-bold text-darkpurple">
                            <span><?= $currentPoints ?> / <?= $targetPoints ?> bodov</span>
                            <span>Úroveň <?= $currentLevel + 1 ?></span>
                        </div>

                        <div class="w-full h-2.5 bg-gray-200 rounded-full overflow-hidden mt-2">
                            <div
                                class="h-full bg-vibrantgreen rounded-full transition-all"
                                style="width: <?= $progressPercent ?>%;"
                            ></div>
                        </div>

                        <p class="mt-2 text-xs text-gray-500">
                            Do Úrovne <?= $currentLevel + 1 ?> vám chýba <?= $remainingPoints ?> bodov
                        </p>

                        <div class="mt-4">
                            <p class="text-xs font-bold text-darkpurple mb-1.5">Aktívne benefity:</p>
                            <ul class="space-y-1 text-xs text-gray-700 list-disc list-inside">
                                <li>Zľava 2% na každú objednávku</li>
                            </ul>
                        </div>
                    </div>
                </article>

            </div>
        </div>
    </section>
</main>