<?php

require_once __DIR__ . '/includes/iniciar.php';

if (esta_logado()) {
    redirecionar(url_base('/painel.php'));
}

redirecionar(url_base('/login.php'));
