<?php

use App\Controllers\HomeController;
use App\Controllers\BocksController;

$app->get("/", [HomeController::class, 'index']);

$app->get("/bocks", [BocksController::class, 'index']);

$app->get("/bocks/create", [BocksController::class, 'create']);

$app->post("/bocks", [BocksController::class, 'store']);
