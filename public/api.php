<?php

require_once "_config.php";

$name = $_GET["name"] ?? null;

header("Content-Type: application/json");
echo json_encode(["message" => \Samplephp\Message::hello($name)]);
