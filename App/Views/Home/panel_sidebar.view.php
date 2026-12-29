<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
?>

<!-- Side panel [SECTION] [LARGE SCREENS] -->
<section class="customer-panel-sidebar hidden lg:flex flex-col items-center w-1/4 bg-darkpurple">
    <div class="flex flex-col items-center w-3/4 mt-6 p-2 bg-lightpurple rounded-xl">
        <p class="text-white text-lg xl:text-2xl text-center font-bold">Aktuálny stav bodov</p>
        <p class="text-vibrantgreen text-lg xl:text-xl font-bold">145b (Úroveň 2)</p>
    </div>

    <a href="<?= $link->url("home.panel_orders") ?>" class="flex w-5/6 h-18 mt-12 py-1 items-center bg-lightpurple rounded-xl">
        <i class="fa-solid fa-grip ml-2 text-4xl text-white"></i>
        <span class="ml-2 text-white text-2xl text-left font-bold">Prehľad</span>
    </a>
    <a href="<?= $link->url("home.panel_history") ?>" class="flex w-5/6 h-18 mt-6 py-2 items-center bg-lightpurple rounded-xl">
        <i class="fa-solid fa-box-open ml-2 text-4xl text-white"></i>
        <span class="ml-2 text-white text-2xl text-left font-bold">História objednávok</span>
    </a>
    <a href="<?= $link->url("home.panel_settings") ?>" class="flex w-5/6 h-18 mt-6 py-1 items-center bg-lightpurple rounded-xl">
        <i class="fa-solid fa-user ml-2 text-4xl text-white"></i>
        <span class="ml-2 text-white text-2xl text-left font-bold">Profil a nastavenia</span>
    </a>
    
    <div class="w-full h-1 mt-auto bg-lightpurple"></div>

    <a href="<?= $link->url('home.index') ?>" class="flex w-5/6 h-18 my-4 items-center bg-lightpurple rounded-xl">
        <i class="fa-solid fa-arrow-left-long ml-4 text-4xl text-white"></i>
        <span class="ml-4 text-white text-2xl text-left font-bold">Hlavná stránka</span>
    </a>     
</section>

<!-- Menu [SMALL SCREENS] -->
<details class="lg:hidden w-full flex flex-col-reverse bg-darkpurple max-h-screen overflow-y-auto">
    <summary class="flex items-center justify-between h-10 px-6 py-3 text-white font-bold cursor-pointer list-none">
        <span>Menu</span>
        <i class="fa-solid fa-bars text-2xl"></i>
    </summary>

    <div class="flex flex-col items-center pb-6">
        <div class="flex flex-col items-center w-3/4 my-6 p-2 bg-lightpurple rounded-xl">
            <p class="text-white text-xl font-bold">Aktuálny stav bodov</p>
            <p class="text-vibrantgreen font-bold">145b (Úroveň 2)</p>
        </div>

        <a href="<?= $link->url("home.panel_orders") ?>" class="flex w-5/6 mt-4 py-2 items-center bg-lightpurple rounded-xl">
            <i class="fa-solid fa-grip ml-2 text-3xl text-white"></i>
            <span class="ml-2 text-white text-xl font-bold">Prehľad</span>
        </a>
        <a href="<?= $link->url("home.panel_history") ?>" class="flex w-5/6 mt-4 py-2 items-center bg-lightpurple rounded-xl">
            <i class="fa-solid fa-box-open ml-2 text-3xl text-white"></i>
            <span class="ml-2 text-white text-xl font-bold">História objednávok</span>
        </a>
        <a href="<?= $link->url("home.panel_settings") ?>" class="flex w-5/6 mt-4 py-2 items-center bg-lightpurple rounded-xl">
            <i class="fa-solid fa-user ml-2 text-3xl text-white"></i>
            <span class="ml-2 text-white text-xl font-bold">Profil a nastavenia</span>
        </a>

        <div class="w-full h-1 mt-6 bg-lightpurple"></div>

        <button class="flex w-5/6 mt-4 py-2 items-center bg-lightpurple rounded-xl">
            <i class="fa-solid fa-arrow-left-long ml-4 text-3xl text-white"></i>
            <span class="ml-4 text-white text-xl font-bold">Hlavná stránka</span>
        </button>
    </div>
</details>