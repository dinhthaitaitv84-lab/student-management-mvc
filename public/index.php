<?php
// Front Controller: mọi yêu cầu đều đi qua tập tin này.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../routes/Router.php';
(new Router())->dispatch();
