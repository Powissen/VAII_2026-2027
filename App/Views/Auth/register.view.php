<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Support\View $view */

$view->setLayout('auth');
?>

<div class="container">
    <div class="row">
        <div class="col-sm-9 col-md-7 col-lg-5 mx-auto">
            <div class="card card-signin my-5">
                <div class="card-body">
                    <h5 class="card-title text-center">Registrácia</h5>
                    <div class="text-center text-danger mb-3">
                        <?= e($message ?? null) ?>
                    </div>
                    <form class="form-signin" method="post" action="<?= $link->url("register") ?>">
                        <div class="form-label-group mb-3">
                            <label for="login" class="form-label">Prihlasovacie meno</label>
                            <input name="login" type="text" id="login" class="form-control" placeholder="Prihlasovacie meno"
                                   required autofocus>
                        </div>

                        <div class="form-label-group mb-3">
                            <label for="email" class="form-label">E-mail (voliteľné)</label>
                            <input name="email" type="email" id="email" class="form-control" placeholder="meno@priklad.sk">
                        </div>

                        <div class="form-label-group mb-3">
                            <label for="password" class="form-label">Heslo</label>
                            <input name="password" type="password" id="password" class="form-control"
                                   placeholder="Heslo" required>
                        </div>

                        <div class="text-center mb-3">
                            <button class="btn btn-primary" type="submit" name="submit">Zaregistrovať sa</button>
                        </div>

                        <div class="text-center">
                            <a href="<?= $link->url("auth.login") ?>">Už máte účet? Prihláste sa</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>