<?php
/*
 * Copyright (c) 2025 Bloxtor (http://bloxtor.com) and Joao Pinto (http://jplpinto.com)
 * 
 * Multi-licensed: BSD 3-Clause | Apache 2.0 | GNU LGPL v3 | HLNC License (http://bloxtor.com/LICENSE_HLNC.md)
 * Choose one license that best fits your needs.
 *
 * Original SQL to Diagram Repo: https://github.com/a19836/sql-to-diagram/
 * Original Bloxtor Repo: https://github.com/a19836/bloxtor
 *
 * YOU ARE NOT AUTHORIZED TO MODIFY OR REMOVE ANY PART OF THIS NOTICE!
 */

include_once dirname(__DIR__) . "/config.php";
include_once get_lib("lib.db.SQLQueryHandler");

$db_driver = isset($_GET["db_driver"]) ? $_GET["db_driver"] : null;
$sql = isset($_POST["sql"]) ? $_POST["sql"] : null;

if ($sql) {
	$data = SQLQueryHandler::parse($sql);
	
	echo json_encode($data);
}
?>
