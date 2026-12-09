<?php

require_once "_config.php";

use Samplephp\Db;

$GLOBALS["viewables"]["head_title"] = "Actions";
$GLOBALS["viewables"]["route"] = "actions";
$GLOBALS["viewables"]["actions"] = Db::all(
    "SELECT id, name, entity_type, entity_id, data, inserted_at
     FROM actions
     ORDER BY inserted_at DESC"
);

require_view("layout/layout");
