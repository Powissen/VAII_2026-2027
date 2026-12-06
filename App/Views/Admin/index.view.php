<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
?>

<div class="container-fluid">
    <div class="row">
        <div class="col">
            <div>
                Welcome, <strong><?= e($user->getName()) ?></strong>!<br><br>
                This part of the application is accessible only after logging in as admin.
            </div>

            <a 
                href="<?= $link->url('category.index') ?>"
                class="bg-darkpurple text-white font-bold rounded-lg p-2">
                Editácia sortimentu
            </a>
        </div>
    </div>
</div>