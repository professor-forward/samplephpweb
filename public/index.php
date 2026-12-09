<?php

require_once "_config.php";

$name = $_POST["myName"] ?? "";

$GLOBALS["viewables"]["head_title"] = "Homepage";
$GLOBALS["viewables"]["route"] = "homepage";
$GLOBALS["viewables"]["name"] = $name;
$GLOBALS["viewables"]["h1"] = \Samplephp\Message::hello($name);

require_view("layout/layout");
