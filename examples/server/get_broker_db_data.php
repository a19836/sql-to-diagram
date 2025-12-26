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

if (!empty($_POST)) {
	$db_driver = isset($_POST["db_driver"]) ? $_POST["db_driver"] : null;
	$db_table = isset($_POST["db_table"]) ? $_POST["db_table"] : null;
	$detailed_info = isset($_POST["detailed_info"]) ? $_POST["detailed_info"] : null;
	
	if ($db_table) {
		$items = isset($tables[$db_table]) ? $tables[$db_table] : null;
		
		if (!$detailed_info) 
			$items = is_array($items) ? array_keys($items) : array();
	}
	else
		$items = array_keys($tables);

	echo json_encode($items);
}
?>
