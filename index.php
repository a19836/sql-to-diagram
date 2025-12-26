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
?>
<style>
h1 {margin-bottom:0; text-align:center;}
h3 {font-size:1.4em; margin:40px 0 0; font-weight:bold;}
h4 {font-size:1.2em; margin:40px 0 0; font-weight:bold;}
h5 {font-size:1em; margin:40px 0 0; font-weight:bold;}
p {margin:0 0 20px; text-align:center;}

.note {text-align:center;}
.note span {text-align:center; margin:0 20px 20px; padding:10px; color:#aaa; border:1px solid #ccc; background:#eee; display:inline-block; border-radius:3px;}

.error {margin:20px 0; text-align:center; color:red;}

.code {display:block; margin:10px 0; padding:0; background:#eee; border:1px solid #ccc; border-radius:3px; position:relative;}
.code:before {content:"php"; position:absolute; top:5px; left:5px; display:block; font-size:80%; opacity:.5;}
.code.xml:before {content:"xml";}
.code textarea {width:100%; height:300px; padding:30px 10px 10px; display:inline-block; background:transparent; border:0; resize:vertical; font-family:monospace;}
.code.short textarea {height:160px;}
</style>

<h1>SQL to Workflow Diagram</h1>
<p>Converts SQL to diagram and diagram to SQL</p>
<div class="note">
		<span>
		This library enables <b>bidirectional conversion between SQL statements and visual workflow diagrams</b>.<br/>
It transforms SQL statements into <b>visual diagrams</b>, and converts those diagrams back into fully functional SQL statements.<br/>
		<br/>
		This approach allows <b>non-programmers</b> to design and maintain SQL queries visually, while still producing clean, structured, and executable SQL statements. At the same time, developers benefit from a <b>controlled, standardized, and predictable architecture</b>, reducing errors and improving maintainability.<br/>
		<br/>
		With this library, users can:<br/>
		<ul style="display:inline-block; text-align:left;">
			<li>Design SQL queries visually using workflows and other no-code fields</li>
			<li>Generate SQL statements automatically from diagrams</li>
			<li>Convert existing SQL statements into editable visual workflows and no-code fields</li>
			<li>Enforce standardized SQL patterns and execution SQL Statements</li>
			<li>Reduce complexity while maintaining full control over application behavior</li>
		</ul>
		<br/>
		This library bridges the gap between <b>visual tools</b> and <b>traditional development</b>, making it ideal for data-access modeling, data-fetch automation, and collaborative environments where both technical and non-technical users participate.
		</span>
</div>
<div style="text-align:center;">
	<h3>
		<a href="examples/" target="examples">Click here to check an example</a>
	</h3>
</div>

<div>
	<h5>Usage sample:</h5>
	<div class="code">
		<textarea readonly>
&lt;php
//create section to edit SQL statements visually.
$rand_number = 552; //choose a number to create multiple sections to edit SQL statements visually.
$sql = "select * from product"; //optional
echo getQueryHtml($rand_number, $sql);
?&gt;

&lt;script>
var rand_number = 552; //same number than above
var force = true;

//call this function to convert the diagram into SQL statement and no-code settings
autoUpdateSqlFromUI(rand_number, force);

//call this function to convert the SQL statements into a diagram or no-code settings
autoUpdateUIFromSql(rand_number, force);
&lt;/script>
		</textarea>
	</div>
</div>

<div>
	<h5>Complete usage sample: <span style="font-weight:normal">(similiar to <a href="examples/" target="examples">examples/index.php</a>)</span></h5>
	<div class="code">
		<textarea readonly>
&lt;?php
include_once __DIR__ . "/config.php";

$rand_number = 552; //choose a number to create multiple sections to edit SQL statements visually.
$default_sql = "
	SELECT 
	`product`.`product_id`, 
	`product`.`name`, 
	`product`.`price`, 
	`product`.`product_type_id` 
	FROM `product`
	WHERE `product`.`product_id` = '#id#'";

//call this function to create a section to edit SQL statements visually.
function getQueryHtml($rand_number, $sql = "") {
	return '
&lt;div rand_number="' . $rand_number . '" class="query"&gt;
								
		&lt;ul class="tabs tabs_transparent query_tabs"&gt;
			&lt;li class="query_design_tab"&gt;&lt;a href="#query_obj_tabs_' . $rand_number . '-1" onClick="initQueryDesign(this, rand_number)"&gt;UI&lt;/a&gt;&lt;/li&gt;
			&lt;li class="query_sql_tab"&gt;&lt;a href="#query_obj_tabs_' . $rand_number . '-2" onClick="initQuerySql(this, rand_number)"&gt;SQL&lt;/a&gt;&lt;/li&gt;
		&lt;/ul&gt;
		
		&lt;div id="query_obj_tabs_' . $rand_number . '-1"&gt;
			&lt;div class="query_insert_update_delete" style="display:none"&gt;
				&lt;div class="query_table"&gt;
					&lt;label&gt;Table:&lt;/label&gt;
					&lt;input type="text" value="" onBlur="onBlurQueryInputField(this, rand_number)" /&gt;
					&lt;span class="icon search" onClick="getTableFromDB(this, rand_number)"&gt;Search&lt;/span&gt;	
				&lt;/div&gt;
				&lt;ul class="tabs tabs_transparent query_insert_update_delete_tabs"&gt;
					&lt;li class="query_insert_update_delete_tabs_attributes"&gt;&lt;a href="#query_insert_update_delete_tabs_' . $rand_number . '-1"&gt;Attributes&lt;/a&gt;&lt;/li&gt;
					&lt;li class="query_insert_update_delete_tabs_conditions"&gt;&lt;a href="#query_insert_update_delete_tabs_' . $rand_number . '-2"&gt;Conditions&lt;/a&gt;&lt;/li&gt;
				&lt;/ul&gt;
				&lt;div id="query_insert_update_delete_tabs_' . $rand_number . '-1" class="attributes query_insert_update_delete_tab"&gt;
					&lt;table&gt;
						&lt;thead class="fields_title"&gt;
							&lt;tr&gt;
								&lt;th class="column table_header"&gt;Column&lt;/th&gt;
								&lt;th class="value table_header"&gt;Value&lt;/th&gt;
								&lt;th class="icon_cell table_header"&gt;&lt;span class="icon add" onClick="addQueryAttribute2(this, rand_number)"&gt;Add&lt;/span&gt;&lt;/span&gt;&lt;/th&gt;
							&lt;/tr&gt;
						&lt;/thead&gt;
						&lt;tbody class="fields"&gt;
						&lt;/tbody&gt;
					&lt;/table&gt;
				&lt;/div&gt;
				&lt;div id="query_insert_update_delete_tabs_' . $rand_number . '-2" class="conditions query_insert_update_delete_tab"&gt;
					&lt;table&gt;
						&lt;thead class="fields_title"&gt;
							&lt;tr&gt;
								&lt;th class="column table_header"&gt;Column&lt;/th&gt;
								&lt;th class="operator table_header"&gt;Operator&lt;/th&gt;
								&lt;th class="value table_header"&gt;Value&lt;/th&gt;
								&lt;th class="icon_cell table_header"&gt;&lt;span class="icon add" onClick="addQueryCondition2(this, rand_number)"&gt;Add&lt;/span&gt;&lt;/span&gt;&lt;/th&gt;
							&lt;/tr&gt;
						&lt;/thead&gt;
						&lt;tbody class="fields"&gt;
						&lt;/tbody&gt;
					&lt;/table&gt;
				&lt;/div&gt;
			&lt;/div&gt;
			
			&lt;div class="query_select"&gt;
				&lt;div class="query_ui"&gt;
					&lt;div id="taskflowchart_' . $rand_number . '" class="taskflowchart"&gt;
						&lt;div id="workflow_menu" class="workflow_menu" onClick="openSubmenu(this)"&gt;
							&lt;ul class="dropdown"&gt;
								&lt;li class="add_new_table" title="Add new Table"&gt;&lt;a class="icon" onClick="return addNewTask(rand_number);"&gt;Add new Table&lt;/a&gt;&lt;/li&gt;
								&lt;li class="update_tables_attributes" title="Update Tables\' Attributes"&gt;&lt;a class="icon" onClick="return updateQueryDBBroker(rand_number, false);"&gt;Update Tables\' Attributes&lt;/a&gt;&lt;/li&gt;
								&lt;li class="toggle_ui" title="Toggle UI"&gt;&lt;a class="icon" onClick="return showOrHideQueryUI(this, rand_number);"&gt;Toggle UI&lt;/a&gt;&lt;/li&gt;
								&lt;li class="toggle_settings" title="Toggle Settings"&gt;&lt;a class="icon" onClick="return showOrHideQuerySettings(this, rand_number);"&gt;Toggle Settings&lt;/a&gt;&lt;/li&gt;
							&lt;/ul&gt;
						&lt;/div&gt;
						&lt;div class="tasks_flow" sync_ui_and_settings="1"&gt;
							
							&lt;div id="" class="myfancypopup choose_table_or_attribute with_title"&gt;
								&lt;div class="title"&gt;Choose a DB Table or Attribute&lt;/div&gt;
								&lt;div class="contents"&gt;
									&lt;div class="db_broker single_broker hidden"&gt;
										&lt;label&gt;DB Broker:&lt;/label&gt;
										&lt;select onChange="updateDBDrivers(this)"&gt;
											&lt;option&gt;&lt;/option&gt;
											&lt;option selected&gt;dbdata&lt;/option&gt;
										&lt;/select&gt;
									&lt;/div&gt;
									&lt;div class="db_driver" &gt;
										&lt;label&gt;DB Driver:&lt;/label&gt;
										&lt;select onChange="updateDBTables(this, ' . $rand_number . ')"&gt;
											&lt;option&gt;&lt;/option&gt;
											&lt;option selected&gt;mysql&lt;/option&gt;
											&lt;option&gt;sqlsvr&lt;/option&gt;
											&lt;option&gt;postgrges&lt;/option&gt;
										&lt;/select&gt;
									&lt;/div&gt;
									&lt;div class="type hidden" &gt;
										&lt;label&gt;Type:&lt;/label&gt;
										&lt;select onChange="updateDBTables(this, ' . $rand_number . ')"&gt;
											&lt;option value="db" &gt;From DB Server&lt;/option&gt;
											&lt;option value="diagram" selected&gt;From DB Diagram&lt;/option&gt;
										&lt;/select&gt;
									&lt;/div&gt;
									&lt;div class="db_table" &gt;
										&lt;label&gt;DB Table:&lt;/label&gt;
										&lt;select onChange="updateDBAttributes(this, ' . $rand_number . ')"&gt;&lt;/select&gt;
										&lt;span class="icon refresh" onClick="refreshDBTables(this)"&gt;&lt;/span&gt;
									&lt;/div&gt;
									&lt;div class="db_attribute" &gt;
										&lt;label&gt;DB Attribute:&lt;/label&gt;
										&lt;select&gt;&lt;/select&gt;
										&lt;span class="icon refresh" onClick="refreshDBAttributes(this)"&gt;&lt;/span&gt;
									&lt;/div&gt;
								&lt;/div&gt;
								&lt;div class="button"&gt;
									&lt;input type="button" value="update" onClick="taskFlowChartObj_' . $rand_number . '.getMyFancyPopupObj().settings.updateFunction(this)" /&gt;
								&lt;/div&gt;
							&lt;/div&gt;
							
						&lt;/div&gt;
					&lt;/div&gt;
					&lt;script&gt;
						;(function() {
							addTaskFlowChart(rand_number, true);
							
							
							setTimeout(function() {//wait until taskFlowChartObj is initialized.
								updateQueryUITableFromQuerySettings(rand_number);
							}, 1000);
						})();
					&lt;/script&gt;
				&lt;/div&gt;
				
				&lt;div class="query_settings"&gt;
					&lt;ul class="tabs tabs_transparent query_settings_tabs"&gt;
						&lt;li class="query_settings_tabs_attributes"&gt;&lt;a href="#query_settings_tabs_' . $rand_number . '-1"&gt;Attributes&lt;/a&gt;&lt;/li&gt;
						&lt;li class="query_settings_tabs_keys"&gt;&lt;a href="#query_settings_tabs_' . $rand_number . '-2"&gt;Keys&lt;/a&gt;&lt;/li&gt;
						&lt;li class="query_settings_tabs_conditions"&gt;&lt;a href="#query_settings_tabs_' . $rand_number . '-3"&gt;Conditions&lt;/a&gt;&lt;/li&gt;
						&lt;li class="query_settings_tabs_group_by"&gt;&lt;a href="#query_settings_tabs_' . $rand_number . '-4"&gt;Group By&lt;/a&gt;&lt;/li&gt;
						&lt;li class="query_settings_tabs_sorting"&gt;&lt;a href="#query_settings_tabs_' . $rand_number . '-5"&gt;Sorting&lt;/a&gt;&lt;/li&gt;
						&lt;li class="query_settings_tabs_limit"&gt;&lt;a href="#query_settings_tabs_' . $rand_number . '-6"&gt;Limit/Start&lt;/a&gt;&lt;/li&gt;
					&lt;/ul&gt;
					&lt;div id="" class="myfancypopup choose_table_or_attribute with_title"&gt;
						&lt;div class="title"&gt;Choose a DB Table or Attribute&lt;/div&gt;
						&lt;div class="contents"&gt;
							&lt;div class="db_broker single_broker hidden"&gt;
								&lt;label&gt;DB Broker:&lt;/label&gt;
								&lt;select onChange="updateDBDrivers(this)"&gt;
									&lt;option&gt;&lt;/option&gt;
									&lt;option selected&gt;dbdata&lt;/option&gt;
								&lt;/select&gt;
							&lt;/div&gt;
							&lt;div class="db_driver" &gt;
								&lt;label&gt;DB Driver:&lt;/label&gt;
								&lt;select onChange="updateDBTables(this, ' . $rand_number . ')"&gt;
									&lt;option&gt;&lt;/option&gt;
									&lt;option selected&gt;mysql&lt;/option&gt;
									&lt;option&gt;sqlsvr&lt;/option&gt;
									&lt;option&gt;postgrges&lt;/option&gt;
								&lt;/select&gt;
							&lt;/div&gt;
							&lt;div class="type hidden" &gt;
								&lt;label&gt;Type:&lt;/label&gt;
								&lt;select onChange="updateDBTables(this, ' . $rand_number . ')"&gt;
									&lt;option value="db" &gt;From DB Server&lt;/option&gt;
									&lt;option value="diagram" selected&gt;From DB Diagram&lt;/option&gt;
								&lt;/select&gt;
							&lt;/div&gt;
							&lt;div class="db_table" &gt;
								&lt;label&gt;DB Table:&lt;/label&gt;
								&lt;select onChange="updateDBAttributes(this, ' . $rand_number . ')"&gt;&lt;/select&gt;
								&lt;span class="icon refresh" onClick="refreshDBTables(this)"&gt;&lt;/span&gt;
							&lt;/div&gt;
							&lt;div class="db_attribute" &gt;
								&lt;label&gt;DB Attribute:&lt;/label&gt;
								&lt;select&gt;&lt;/select&gt;
								&lt;span class="icon refresh" onClick="refreshDBAttributes(this)"&gt;&lt;/span&gt;
							&lt;/div&gt;
						&lt;/div&gt;
						&lt;div class="button"&gt;
							&lt;input type="button" value="update" onClick="taskFlowChartObj_' . $rand_number . '.getMyFancyPopupObj().settings.updateFunction(this)" /&gt;
						&lt;/div&gt;
					&lt;/div&gt;
					&lt;span class="icon view advanced_query_settings" onClick="showOrHideExtraQuerySettings(this, rand_number)"&gt;Toggle Advanced Settings&lt;/span&gt;
					&lt;div id="query_settings_tabs_' . $rand_number . '-1" class="attributes query_settings_tab"&gt;
						&lt;table&gt;
							&lt;thead class="fields_title"&gt;
								&lt;tr&gt;
									&lt;th class="table table_header"&gt;Table&lt;/th&gt;
									&lt;th class="column table_header"&gt;Column&lt;/th&gt;
									&lt;th class="name table_header"&gt;Name&lt;/th&gt;
									&lt;th class="icon_cell table_header"&gt;&lt;span class="icon add" onClick="addQueryAttribute1(this, rand_number)"&gt;Add&lt;/span&gt;&lt;/th&gt;
								&lt;/tr&gt;
							&lt;/thead&gt;
							&lt;tbody class="fields"&gt;
							&lt;/tbody&gt;
						&lt;/table&gt;
					&lt;/div&gt;
					&lt;div id="query_settings_tabs_' . $rand_number . '-2" class="keys query_settings_tab"&gt;
						&lt;table&gt;
							&lt;thead class="fields_title"&gt;
								&lt;tr&gt;
									&lt;th class="ptable table_header"&gt;Primary Table&lt;/th&gt;
									&lt;th class="pcolumn table_header"&gt;Primary Column&lt;/th&gt;
									&lt;th class="operator table_header"&gt;Operator&lt;/th&gt;
									&lt;th class="ftable table_header"&gt;Foreign Table&lt;/th&gt;
									&lt;th class="fcolumn table_header"&gt;Foreign Column&lt;/th&gt;
									&lt;th class="value table_header"&gt;Value&lt;/th&gt;
									&lt;th class="join table_header"&gt;Join&lt;/th&gt;
									&lt;th class="icon_cell table_header"&gt;&lt;span class="icon add" onClick="addQueryKey(this, rand_number)"&gt;Add&lt;/span&gt;&lt;/th&gt;
								&lt;/tr&gt;
							&lt;/thead&gt;
							&lt;tbody class="fields"&gt;
							&lt;/tbody&gt;
						&lt;/table&gt;
					&lt;/div&gt;
					&lt;div id="query_settings_tabs_' . $rand_number . '-3" class="conditions query_settings_tab"&gt;
						&lt;table&gt;
							&lt;thead class="fields_title"&gt;
								&lt;tr&gt;
									&lt;th class="table table_header"&gt;Table&lt;/th&gt;
									&lt;th class="column table_header"&gt;Column&lt;/th&gt;
									&lt;th class="operator table_header"&gt;Operator&lt;/th&gt;
									&lt;th class="value table_header"&gt;Value&lt;/th&gt;
									&lt;th class="icon_cell table_header"&gt;&lt;span class="icon add" onClick="addQueryCondition1(this, rand_number)"&gt;Add&lt;/span&gt;&lt;/th&gt;
								&lt;/tr&gt;
							&lt;/thead&gt;
							&lt;tbody class="fields"&gt;
							&lt;/tbody&gt;
						&lt;/table&gt;
					&lt;/div&gt;
					&lt;div id="query_settings_tabs_' . $rand_number . '-4" class="groups_by query_settings_tab"&gt;
						&lt;table&gt;
							&lt;thead class="fields_title"&gt;
								&lt;tr&gt;
									&lt;th class="table table_header"&gt;Table&lt;/th&gt;
									&lt;th class="column table_header"&gt;Column&lt;/th&gt;
									&lt;th class="icon_cell table_header"&gt;&lt;span class="icon add" onClick="addQueryGroupBy(this, rand_number)"&gt;Add&lt;/span&gt;&lt;/th&gt;
								&lt;/tr&gt;
							&lt;/thead&gt;
							&lt;tbody class="fields"&gt;
							&lt;/tbody&gt;
						&lt;/table&gt;
					&lt;/div&gt;
					&lt;div id="query_settings_tabs_' . $rand_number . '-5" class="sorts query_settings_tab"&gt;
						&lt;table&gt;
							&lt;thead class="fields_title"&gt;
								&lt;tr&gt;
									&lt;th class="table table_header"&gt;Table&lt;/th&gt;
									&lt;th class="column table_header"&gt;Column&lt;/th&gt;
									&lt;th class="order table_header"&gt;Order&lt;/th&gt;
									&lt;th class="icon_cell table_header"&gt;&lt;span class="icon add" onClick="addQuerySort(this, rand_number)"&gt;Add&lt;/span&gt;&lt;/th&gt;
								&lt;/tr&gt;
							&lt;/thead&gt;
							&lt;tbody class="fields"&gt;
							&lt;/tbody&gt;
						&lt;/table&gt;
					&lt;/div&gt;
					&lt;div id="query_settings_tabs_' . $rand_number . '-6" class="limit_start query_settings_tab"&gt;
						&lt;div class="sub_limit_start"&gt;
							&lt;div class="start"&gt;
								&lt;label&gt;Start:&lt;/label&gt;
								&lt;input type="text" value="" onBlur="onBlurQueryInputField(this, rand_number)" /&gt;
							&lt;/div&gt;
							&lt;div class="limit"&gt;
								&lt;label&gt;Limit:&lt;/label&gt;
								&lt;input type="text" value="" onBlur="onBlurQueryInputField(this, rand_number)" /&gt;
							&lt;/div&gt;
						&lt;/div&gt;
					&lt;/div&gt;
				&lt;/div&gt;
			&lt;/div&gt;
		&lt;/div&gt;
		&lt;div id="query_obj_tabs_' . $rand_number . '-2" class="sql_text_area"&gt;
			&lt;textarea&gt;' . $sql . '&lt;/textarea&gt;
		&lt;/div&gt;
	&lt;/div&gt;';
}
?&gt;
&lt;!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd"&gt;
&lt;html&gt;
&lt;head&gt;
	&lt;meta http-equiv="Content-Type" content="text/html; charset=utf-8"&gt;
	&lt;link rel="icon" href="data:;base64,=" /&gt;
	
	&lt;!-- DIAGRAM --&gt;
	&lt;link rel="stylesheet" href="css/global.css" type="text/css" charset="utf-8" /&gt;
	&lt;link rel="stylesheet" href="css/bloxtor_global.css" type="text/css" charset="utf-8" /&gt;
	&lt;script language="javascript" type="text/javascript" src="js/global.js"&gt;&lt;/script&gt;
	
	&lt;!-- DIAGRAM - Add Fontawsome Icons CSS --&gt;
	&lt;link rel="stylesheet" href="../jquerytaskflowchart/examples/logic_workflow/lib/fontawesome/css/all.min.css"&gt;

	&lt;!-- DIAGRAM - Add Icons CSS files --&gt;
	&lt;link rel="stylesheet" href="css/icons.css" type="text/css" charset="utf-8" /&gt;

	&lt;!-- DIAGRAM - Colors --&gt;
	&lt;script language="javascript" type="text/javascript" src="../jquerytaskflowchart/examples/logic_workflow/js/color.js"&gt;&lt;/script&gt;
	
	&lt;!-- DIAGRAM - Add jquery lib --&gt;
	&lt;script language="javascript" type="text/javascript" src="../jquerytaskflowchart/lib/jquery/js/jquery-1.8.1.min.js"&gt;&lt;/script&gt;
	&lt;script language="javascript" type="text/javascript" src="../jquerytaskflowchart/lib/jquery/js/jquery.center.js"&gt;&lt;/script&gt;
	
	&lt;!-- DIAGRAM - Add Jquery UI JS and CSS files --&gt;
	&lt;link rel="stylesheet" href="../jquerytaskflowchart/lib/jqueryui/css/jquery-ui-1.11.4.css" type="text/css" /&gt;
	&lt;script language="javascript" type="text/javascript" src="../jquerytaskflowchart/lib/jqueryui/js/jquery-ui-1.11.4.min.js"&gt;&lt;/script&gt;
	
	&lt;!-- DIAGRAM - Add Jquery Tap-Hold Event JS file --&gt;
	&lt;script language="javascript" type="text/javascript" src="../jquerytaskflowchart/lib/jquerytaphold/taphold.js"&gt;&lt;/script&gt;

	&lt;!-- DIAGRAM - Jquery Touch Punch to work on mobile devices with touch --&gt;
	&lt;script type="text/javascript" src="../jquerytaskflowchart/lib/jqueryuitouchpunch/jquery.ui.touch-punch.min.js"&gt;&lt;/script&gt;
	
	&lt;!-- DIAGRAM - Add Fancy LighBox lib --&gt;
	&lt;link rel="stylesheet" href="../jquerytaskflowchart/lib/jquerymyfancylightbox/css/style.css" type="text/css" charset="utf-8" media="screen, projection" /&gt;
	&lt;script language="javascript" type="text/javascript" src="../jquerytaskflowchart/lib/jquerymyfancylightbox/js/jquery.myfancybox.js"&gt;&lt;/script&gt;

	&lt;!-- DIAGRAM - Add LeaderLine main JS and CSS files --&gt;
	&lt;link rel="stylesheet" href="../jquerytaskflowchart/lib/leaderline/leader-line.css" type="text/css" charset="utf-8" /&gt;
	&lt;script language="javascript" type="text/javascript" src="../jquerytaskflowchart/lib/leaderline/leader-line.js"&gt;&lt;/script&gt;
	&lt;script language="javascript" type="text/javascript" src="../jquerytaskflowchart/lib/leaderline/LeaderLineFlowHandler.js"&gt;&lt;/script&gt;

	&lt;!-- DIAGRAM - Add TaskFlowChart main JS and CSS files --&gt;
	&lt;link rel="stylesheet" href="../jquerytaskflowchart/css/style.css" type="text/css" charset="utf-8" /&gt;
	&lt;link rel="stylesheet" href="../jquerytaskflowchart/css/print.css" type="text/css" charset="utf-8" media="print" /&gt;
	&lt;script type="text/javascript" src="../jquerytaskflowchart/js/ExternalLibHandler.js"&gt;&lt;/script&gt;
	&lt;script type="text/javascript" src="../jquerytaskflowchart/js/TaskFlowChart.js"&gt;&lt;/script&gt;

	&lt;!-- DIAGRAM - Add ContextMenu main JS and CSS files --&gt;
	&lt;link rel="stylesheet" href="../jquerytaskflowchart/lib/jquerymycontextmenu/css/style.css" type="text/css" charset="utf-8" /&gt;
	&lt;script language="javascript" type="text/javascript" src="../jquerytaskflowchart/lib/jquerymycontextmenu/js/jquery.mycontextmenu.js"&gt;&lt;/script&gt;

	&lt;!-- DIAGRAM - Parse_Str --&gt;
	&lt;script type="text/javascript" src="../jquerytaskflowchart/lib/phpjs/functions/strings/parse_str.js"&gt;&lt;/script&gt;

	&lt;!-- DIAGRAM - Add DropDowns main JS and CSS files --&gt;
	&lt;link rel="stylesheet" href="../jquerytaskflowchart/lib/jquerysimpledropdowns/css/style.css" type="text/css" charset="utf-8" /&gt;
	&lt;!--[if lte IE 7]&gt;
		     &lt;link rel="stylesheet" href="../jquerytaskflowchart/lib/jquerysimpledropdowns/css/ie.css" type="text/css" charset="utf-8" /&gt;
	&lt;![endif]--&gt;
	&lt;script language="javascript" type="text/javascript" src="../jquerytaskflowchart/lib/jquerysimpledropdowns/js/jquery.dropdownPlain.js"&gt;&lt;/script&gt;
	
	&lt;!-- DIAGRAM - Add MD5 JS File --&gt;
	&lt;script language="javascript" type="text/javascript" src="../jquerytaskflowchart/lib/jquery/js/jquery.md5.js"&gt;&lt;/script&gt;
	
	&lt;!-- DIAGRAM - Add Menus JS file --&gt;
	&lt;script language="javascript" type="text/javascript" src="../jquerytaskflowchart/js/menu.js"&gt;&lt;/script&gt;
	
	&lt;!-- DIAGRAM - Add TASKS JS and CSS files --&gt;
	&lt;link rel="stylesheet" href="task/css/global.css" type="text/css" charset="utf-8" /&gt;
	&lt;link rel="stylesheet" href="task/css/task_query.css" type="text/css" charset="utf-8" /&gt;
	&lt;script language="javascript" type="text/javascript" src="task/js/global.js"&gt;&lt;/script&gt;
	&lt;script language="javascript" type="text/javascript" src="task/js/diagram_global.js"&gt;&lt;/script&gt;
	&lt;script language="javascript" type="text/javascript" src="task/js/task_query.js"&gt;&lt;/script&gt;
	
	&lt;!-- CODE --&gt;
	&lt;!-- CODE - Add ACE-Editor --&gt;
	&lt;script type="text/javascript" src="../vendor/acecodeeditor/src-min-noconflict/ace.js"&gt;&lt;/script&gt;
	&lt;script type="text/javascript" src="../vendor/acecodeeditor/src-min-noconflict/ext-language_tools.js"&gt;&lt;/script&gt;
	
	&lt;!-- CODE - Message --&gt;
	&lt;link rel="stylesheet" href="../vendor/jquerymystatusmessage/css/style.css" type="text/css" charset="utf-8" /&gt;
	&lt;script language="javascript" type="text/javascript" src="../vendor/jquerymystatusmessage/js/statusmessage.js"&gt;&lt;/script&gt;
	
	&lt;!-- Edit QUERY JS and CSS files --&gt;
	&lt;link rel="stylesheet" href="css/edit_query.css" type="text/css" charset="utf-8" /&gt;
	&lt;script language="javascript" type="text/javascript" src="js/edit_query.js"&gt;&lt;/script&gt;

	&lt;link rel="stylesheet" href="css/edit_single_query.css" type="text/css" charset="utf-8" /&gt;
	&lt;script language="javascript" type="text/javascript" src="js/edit_single_query.js"&gt;&lt;/script&gt;

	&lt;!-- LOCAL --&gt;
	&lt;link rel="stylesheet" type="text/css" href="css/bloxtor_layout.css" /&gt;
	&lt;link rel="stylesheet" type="text/css" href="css/style.css" /&gt;
	
	&lt;script&gt;
		var new_relationship_attribute1_html = '		&lt;tr class="field"&gt;			&lt;td class="table"&gt;				&lt;input type="text" value="" onFocus="onFocusTableField(this)" onBlur="onBlurQueryTableField(this, #rand#)" /&gt;				&lt;span class="icon search" onClick="getQueryTableFromDB(this, #rand#)"&gt;Search&lt;/span&gt;			&lt;/td&gt;			&lt;td class="column"&gt;				&lt;input type="text" value="" onFocus="onFocusAttributeField(this)" onBlur="onBlurQueryAttributeField(this, #rand#)" /&gt;				&lt;span class="icon search" onClick="getQueryTableAttributeFromDB(this, \'input\', #rand#)"&gt;Search&lt;/span&gt;			&lt;/td&gt;			&lt;td class="name"&gt;				&lt;input type="text" value="" onBlur="onBlurQueryInputField(this, #rand#)" /&gt;			&lt;/td&gt;			&lt;td class="icon_cell table_header"&gt;&lt;span class="icon delete" onClick="deleteQueryAttribute(this, #rand#);"&gt;Remove&lt;/span&gt;&lt;/td&gt;		&lt;/tr&gt;';
		var new_relationship_attribute2_html = '		&lt;tr class="field"&gt;			&lt;td class="column"&gt;				&lt;input type="text" value="" onBlur="onBlurQueryInputField(this, #rand#)" /&gt;				&lt;span class="icon search" onClick="getTableAttributeFromDB(this, \'input\', #rand#)"&gt;Search&lt;/span&gt;			&lt;/td&gt;			&lt;td class="value"&gt;				&lt;input type="text" value="" onBlur="onBlurQueryInputField(this, #rand#)" /&gt;			&lt;/td&gt;			&lt;td class="icon_cell table_header"&gt;&lt;span class="icon delete" onClick="deleteQueryField(this, #rand#);"&gt;Remove&lt;/span&gt;&lt;/td&gt;		&lt;/tr&gt;';
		var new_relationship_key_html = '			&lt;tr class="field"&gt;				&lt;td class="ptable"&gt;					&lt;input type="text" value="" onFocus="onFocusQueryKey(this);" onBlur="onBlurQueryKey(this, #rand#);" /&gt;					&lt;span class="icon search" onClick="getQueryTableFromDB(this, #rand#)"&gt;Search&lt;/span&gt;				&lt;/td&gt;				&lt;td class="pcolumn"&gt;					&lt;input type="text" value="" onFocus="onFocusQueryKey(this);" onBlur="onBlurQueryKey(this, #rand#);" /&gt;					&lt;span class="icon search" onClick="getQueryTableAttributeFromDB(this, \'input\', #rand#)"&gt;Search&lt;/span&gt;				&lt;/td&gt;				&lt;td class="operator"&gt;					&lt;select onFocus="onFocusQueryKey(this);" onChange="onBlurQueryKey(this, #rand#);"&gt;						&lt;option&gt;&lt;/option&gt;	&lt;option &gt;=&lt;/option&gt;	&lt;option &gt;!=&lt;/option&gt;	&lt;option &gt;&gt;&lt;/option&gt;	&lt;option &gt;&gt;=&lt;/option&gt;	&lt;option &gt;&lt;=&lt;/option&gt;	&lt;option &gt;like&lt;/option&gt;	&lt;option &gt;not like&lt;/option&gt;	&lt;option &gt;in&lt;/option&gt;	&lt;option &gt;not in&lt;/option&gt;	&lt;option &gt;is&lt;/option&gt;	&lt;option &gt;is not&lt;/option&gt;		&lt;/select&gt;				&lt;/td&gt;				&lt;td class="ftable"&gt;					&lt;input type="text" value="" onFocus="onFocusQueryKey(this);" onBlur="onBlurQueryKey(this, #rand#);" /&gt;					&lt;span class="icon search" onClick="getQueryTableFromDB(this, #rand#)"&gt;Search&lt;/span&gt;				&lt;/td&gt;				&lt;td class="fcolumn"&gt;					&lt;input type="text" value="" onFocus="onFocusQueryKey(this);" onBlur="onBlurQueryKey(this, #rand#);" /&gt;					&lt;span class="icon search" onClick="getQueryTableAttributeFromDB(this, \'input\', #rand#)"&gt;Search&lt;/span&gt;				&lt;/td&gt;				&lt;td class="value"&gt;					&lt;input type="text" value="" onFocus="onFocusQueryKey(this);" onBlur="onBlurQueryKey(this, #rand#);" /&gt;				&lt;/td&gt;				&lt;td class="join"&gt;					&lt;select onFocus="onFocusQueryKey(this);" onChange="onBlurQueryKey(this, #rand#);"&gt;	&lt;option &gt;inner&lt;/option&gt;	&lt;option &gt;left&lt;/option&gt;	&lt;option &gt;right&lt;/option&gt;	&lt;/select&gt;				&lt;/td&gt;				&lt;td class="icon_cell table_header"&gt;&lt;span class="icon delete" onClick="deleteQueryKey(this, #rand#);"&gt;Remove&lt;/span&gt;&lt;/td&gt;			&lt;/tr&gt;';
		var new_relationship_condition1_html = '			&lt;tr class="field"&gt;				&lt;td class="table"&gt;					&lt;input type="text" value="" onBlur="onBlurQueryInputField(this, #rand#)" /&gt;					&lt;span class="icon search" onClick="getQueryTableFromDB(this, #rand#)"&gt;Search&lt;/span&gt;				&lt;/td&gt;				&lt;td class="column"&gt;					&lt;input type="text" value="" onBlur="onBlurQueryInputField(this, #rand#)" /&gt;					&lt;span class="icon search" onClick="getQueryTableAttributeFromDB(this, \'input\', #rand#)"&gt;Search&lt;/span&gt;				&lt;/td&gt;				&lt;td class="operator"&gt;					&lt;select onChange="onBlurQueryInputField(this, #rand#)"&gt;						&lt;option&gt;&lt;/option&gt;	&lt;option &gt;=&lt;/option&gt;	&lt;option &gt;!=&lt;/option&gt;	&lt;option &gt;&gt;&lt;/option&gt;	&lt;option &gt;&gt;=&lt;/option&gt;	&lt;option &gt;&lt;=&lt;/option&gt;	&lt;option &gt;like&lt;/option&gt;	&lt;option &gt;not like&lt;/option&gt;	&lt;option &gt;in&lt;/option&gt;	&lt;option &gt;not in&lt;/option&gt;	&lt;option &gt;is&lt;/option&gt;	&lt;option &gt;is not&lt;/option&gt;	&lt;/select&gt;				&lt;/td&gt;				&lt;td class="value"&gt;					&lt;input type="text" value="" onBlur="onBlurQueryInputField(this, #rand#)" /&gt;				&lt;/td&gt;				&lt;td class="icon_cell table_header"&gt;&lt;span class="icon delete" onClick="deleteQueryField(this, #rand#);"&gt;Remove&lt;/span&gt;&lt;/td&gt;			&lt;/tr&gt;';
		var new_relationship_condition2_html = '			&lt;tr class="field"&gt;				&lt;td class="column"&gt;					&lt;input type="text" value="" onBlur="onBlurQueryInputField(this, #rand#)" /&gt;					&lt;span class="icon search" onClick="getTableAttributeFromDB(this, \'input\', #rand#)"&gt;Search&lt;/span&gt;				&lt;/td&gt;				&lt;td class="operator"&gt;					&lt;select onChange="onBlurQueryInputField(this, #rand#)"&gt;						&lt;option&gt;&lt;/option&gt;	&lt;option &gt;=&lt;/option&gt;	&lt;option &gt;!=&lt;/option&gt;	&lt;option &gt;&gt;&lt;/option&gt;	&lt;option &gt;&gt;=&lt;/option&gt;	&lt;option &gt;&lt;=&lt;/option&gt;	&lt;option &gt;like&lt;/option&gt;	&lt;option &gt;not like&lt;/option&gt;	&lt;option &gt;in&lt;/option&gt;	&lt;option &gt;not in&lt;/option&gt;	&lt;option &gt;is&lt;/option&gt;	&lt;option &gt;is not&lt;/option&gt;	&lt;/select&gt;				&lt;/td&gt;				&lt;td class="value"&gt;					&lt;input type="text" value="" onBlur="onBlurQueryInputField(this, #rand#)" /&gt;				&lt;/td&gt;				&lt;td class="icon_cell table_header"&gt;&lt;span class="icon delete" onClick="deleteQueryField(this, #rand#);"&gt;Remove&lt;/span&gt;&lt;/td&gt;			&lt;/tr&gt;';
		var new_relationship_group_by_html = '		&lt;tr class="field"&gt;			&lt;td class="table"&gt;				&lt;input type="text" value="" onBlur="onBlurQueryInputField(this, #rand#)" /&gt;				&lt;span class="icon search" onClick="getQueryTableFromDB(this, #rand#)"&gt;Search&lt;/span&gt;			&lt;/td&gt;			&lt;td class="column"&gt;				&lt;input type="text" value="" onBlur="onBlurQueryInputField(this, #rand#)" /&gt;				&lt;span class="icon search" onClick="getQueryTableAttributeFromDB(this, \'input\', #rand#)"&gt;Search&lt;/span&gt;			&lt;/td&gt;			&lt;td class="icon_cell table_header"&gt;&lt;span class="icon delete" onClick="deleteQueryField(this, #rand#);"&gt;Remove&lt;/span&gt;&lt;/td&gt;		&lt;/tr&gt;';
		var new_relationship_sort_html = '			&lt;tr class="field"&gt;				&lt;td class="table"&gt;					&lt;input type="text" value="" onBlur="onBlurQueryInputField(this, #rand#)" /&gt;					&lt;span class="icon search" onClick="getQueryTableFromDB(this, #rand#)"&gt;Search&lt;/span&gt;				&lt;/td&gt;				&lt;td class="column"&gt;					&lt;input type="text" value="" onBlur="onBlurQueryInputField(this, #rand#)" /&gt;					&lt;span class="icon search" onClick="getQueryTableAttributeFromDB(this, \'input\', #rand#)"&gt;Search&lt;/span&gt;				&lt;/td&gt;				&lt;td class="order"&gt;					&lt;select onChange="onBlurQueryInputField(this, #rand#)"&gt;	&lt;option &gt;ASC&lt;/option&gt;	&lt;option &gt;DESC&lt;/option&gt;	&lt;/select&gt;				&lt;/td&gt;				&lt;td class="icon_cell table_header"&gt;&lt;span class="icon delete" onClick="deleteQueryField(this, #rand#);"&gt;Remove&lt;/span&gt;&lt;/td&gt;			&lt;/tr&gt;';

		var task_table_type_id = "d0d250c0";
		var tasks_settings = {
			"d0d250c0": {
				"task_menu": {
					"show_properties_menu": false
				},
				"connection_menu": {
					"show_set_label_menu": false,
					"show_overlay_types_menu": false
				},
				"callback": {
					"on_load_connection_properties": DBQueryTaskPropertyObj.onLoadConnectionProperties,
					"on_submit_connection_properties": DBQueryTaskPropertyObj.onSubmitConnectionProperties,
					"on_complete_connection_properties": DBQueryTaskPropertyObj.onCompleteConnectionProperties,
					"on_cancel_connection_properties": DBQueryTaskPropertyObj.onCancelConnectionProperties,
					"on_start_task_label": DBQueryTaskPropertyObj.onStartLabel,
					"on_check_task_label": DBQueryTaskPropertyObj.onCheckLabel,
					"on_complete_task_label": DBQueryTaskPropertyObj.onCompleteLabel,
					"on_cancel_task_label": DBQueryTaskPropertyObj.onCompleteLabel,
					"on_complete_select_start_task": DBQueryTaskPropertyObj.onCompleteSelectStartTask,
					"on_success_task_creation": DBQueryTaskPropertyObj.onTaskCreation,
					"on_success_connection_drag": DBQueryTaskPropertyObj.onSuccessConnectionDrag,
					"on_success_connection_drop": DBQueryTaskPropertyObj.onSuccessConnectionDrop,
					"on_success_connection_deletion": DBQueryTaskPropertyObj.onSuccessConnectionDeletion,
					"on_show_task_menu": DBQueryTaskPropertyObj.onShowTaskMenu,
					"on_click_connection": showConnectionPropertiesIfExists
				},
				"center_inner_elements": false
			}
		};

		DBQueryTaskPropertyObj.on_click_checkbox = onClickQueryAtributeCheckBox;
		DBQueryTaskPropertyObj.on_delete_table = onDeleteQueryTable;
		DBQueryTaskPropertyObj.on_complete_table_label = prepareTableLabelSettings;
		DBQueryTaskPropertyObj.on_complete_connection_properties = prepareTablesRelationshipKeys;
		DBQueryTaskPropertyObj.on_complete_select_start_task = prepareTableStartTask;

		var get_sql_from_query_obj = "server/get_sql_from_query_obj.php?db_broker=#db_broker#&db_driver=#db_driver#";
		var get_query_obj_from_sql = "server/get_query_obj_from_sql.php?db_broker=#db_broker#&db_driver=#db_driver#";
		var get_broker_db_data_url = "server/get_broker_db_data.php";
		var default_dal_broker = "dbdata";
		var default_db_driver = "mysql";
		var default_db_type = "diagram";
		var default_db_table = "product";
		
		if (typeof db_brokers_drivers_tables_attributes == "undefined") {
			var db_brokers_drivers_tables_attributes = {};
			db_brokers_drivers_tables_attributes["dbdata"] = {};
			db_brokers_drivers_tables_attributes["dbdata"]["mysql"] = {
				db: {},
				diagram: {}
			};
			db_brokers_drivers_tables_attributes["dbdata"]["sqlsvr"] = {
				db: {},
				diagram: {}
			};
			db_brokers_drivers_tables_attributes["dbdata"]["postgres"] = {
				db: {},
				diagram: {}
			};
		}
		
		getDBAttributes(default_dal_broker, default_db_driver, default_db_type, default_db_table);
		
		var rand_number = &lt;? echo $rand_number; ?&gt;;
	&lt;/script&gt;
&lt;/head&gt;
&lt;body&gt;
	&lt;div id="main_column"&gt;
		
		&lt;!-- taskflowchart global --&gt;
		&lt;div id="taskflowchart_global"&gt;
			&lt;div class="tasks_menu scroll"&gt;
				&lt;ul class="tasks_groups"&gt;
					&lt;li class="tasks_group tasks_group_others"&gt;
						&lt;div class="tasks_group_tasks"&gt;
							&lt;div class="task task_menu task_d0d250c0 task_query" type="d0d250c0" tag="query" title="QUERY"&gt;&lt;span&gt;QUERY&lt;/span&gt;&lt;/div&gt;
						&lt;/div&gt;
						&lt;div style="clear:left; float:none;"&gt;&lt;/div&gt;
					&lt;/li&gt;
				&lt;/ul&gt;
			&lt;/div&gt;
			&lt;div class="tasks_properties hidden"&gt;
				&lt;div class="task_properties task_properties_d0d250c0"&gt;
					&lt;div class="db_query_task_html"&gt;
						&lt;div class="task_property_exit" exit_id="layer_exit" exit_color="#31498f" exit_type="Flowchart" exit_overlay="No Arrows With Directional Arrow"&gt;&lt;/div&gt;
					&lt;/div&gt;
				&lt;/div&gt;
			&lt;/div&gt;
			&lt;div class="connections_properties hidden"&gt;
				&lt;div class="connection_properties connection_properties_d0d250c0"&gt;
					&lt;div class="db_table_connection_html"&gt;
						&lt;div class="header"&gt;
							&lt;label&gt;Tables Join:&lt;/label&gt;
							&lt;select class="connection_property_field tables_join" name="tables_join"&gt;
								&lt;option&gt;inner&lt;/option&gt;
								&lt;option&gt;left&lt;/option&gt;
								&lt;option&gt;righ&lt;/option&gt;
							&lt;/select&gt;
							&lt;input class="connection_property_field source_table" type="text" name="source_table" value="" /&gt;
							&lt;input class="connection_property_field target_table" type="text" name="target_table" value="" /&gt;
						&lt;/div&gt;
						&lt;table&gt;
							&lt;thead&gt;
								&lt;tr&gt;
									&lt;th class="source_column table_header"&gt;&lt;/th&gt;
									&lt;th class="operator table_header"&gt;operator&lt;/th&gt;
									&lt;th class="target_column table_header"&gt;&lt;/th&gt;
									&lt;th class="column_value table_header"&gt;value&lt;/th&gt;
									&lt;th class="table_attr_icons"&gt;
										&lt;a class="icon add" onClick="DBQueryTaskPropertyObj.addTableJoinKey(this)"&gt;ADD&lt;/a&gt;
									&lt;/th&gt;
								&lt;/tr&gt;
							&lt;/thead&gt;
							&lt;tbody class="table_attrs"&gt;
							&lt;/tbody&gt;
						&lt;/table&gt;
						&lt;div class="delete_connection_button"&gt;
							&lt;button onClick="removeTableConnectionFromConnectionProperties(this)"&gt;Delete Connection Between Tables&lt;/button&gt;
						&lt;/div&gt;
					&lt;/div&gt;
				&lt;/div&gt;
			&lt;/div&gt;
		&lt;/div&gt;
		
		&lt;div class="edit_single_query covertable_sql"&gt;
			&lt;div class="menu top_bar"&gt;
				&lt;ul class="dropdown"&gt;
					&lt;li class="select_query" title="Table"&gt;
						&lt;a&gt;Table&lt;/a&gt;
						&lt;ul&gt;
							&lt;li class="add_new_table select_query" title="Add new Table"&gt;&lt;a onclick="return addNewTask(rand_number);"&gt;&lt;i class="icon add"&gt;&lt;/i&gt; Add Table&lt;/a&gt;&lt;/li&gt;
							&lt;li class="update_tables_attributes select_query" title="Update Tables' Attributes"&gt;&lt;a onclick="return updateQueryDBBroker(rand_number, false);"&gt;&lt;i class="icon update_tables_attributes"&gt;&lt;/i&gt; Update Tables' Attributes&lt;/a&gt;&lt;/li&gt;
							&lt;li class="select_query" title="Empty Diagram"&gt;
								&lt;a onClick="emptyTablesDiagam(rand_number);return false;"&gt;&lt;i class="icon empty_diagram"&gt;&lt;/i&gt; Empty Diagram&lt;/a&gt;
							&lt;/li&gt;
						&lt;/ul&gt;
					&lt;/li&gt;
					&lt;li class="" title="Panels"&gt;
						&lt;a&gt;Panels&lt;/a&gt;
						&lt;ul&gt;
							&lt;li class="is_convertable_sql" title="Is SQL convertable"&gt;&lt;a onClick="onChangeIsConvertableSQL(this)" previous_auto_convert="1"&gt;&lt;i class="icon toggle_ids"&gt;&lt;/i&gt; &lt;span&gt;Disable SQL convertable&lt;/span&gt; &lt;input type="checkbox" checked/&gt;&lt;/a&gt;&lt;/li&gt;
							&lt;li class="toggle_ui select_query" title="Toggle Query Diagram"&gt;&lt;a class="toggle_icon active" onclick="return showOrHideSingleQueryUI(this, rand_number);"&gt;&lt;i class="icon toggle_ui"&gt;&lt;/i&gt; &lt;span&gt;Hide Query Diagram&lt;/span&gt; &lt;input type="checkbox" checked/&gt;&lt;/a&gt;&lt;/li&gt;
							&lt;li class="toggle_settings" title="Toggle Query Settings"&gt;&lt;a class="toggle_icon active" onclick="return showOrHideSingleQuerySettings(this, rand_number);"&gt;&lt;i class="icon toggle_settings"&gt;&lt;/i&gt; &lt;span&gt;Hide Query Settings&lt;/span&gt; &lt;input type="checkbox" checked/&gt;&lt;/a&gt;&lt;/li&gt;
						&lt;/ul&gt;
					&lt;/li&gt;
					&lt;li class="select_query" title="Generate"&gt;
						&lt;a&gt;Generate&lt;/a&gt;
						&lt;ul&gt;
							&lt;li class="create_sql_from_ui select_query" title="Generate SQL From Diagram"&gt;&lt;a onClick="autoUpdateSqlFromUI(rand_number, true)"&gt;&lt;i class="icon create_sql_from_ui"&gt;&lt;/i&gt; Generate SQL From Diagram&lt;/a&gt;&lt;/li&gt;
							&lt;li class="create_ui_from_sql select_query" title="Generate Diagram From Settings"&gt;&lt;a onClick="autoUpdateUIFromSql(rand_number, true)"&gt;&lt;i class="icon create_ui_from_sql"&gt;&lt;/i&gt; Generate Diagram From Settings&lt;/a&gt;&lt;/li&gt;
						&lt;/ul&gt;
					&lt;/li&gt;
				&lt;/ul&gt;
			&lt;/div&gt;
			
			&lt;div id="choose_db_table_or_attribute" class="myfancypopup choose_table_or_attribute with_title"&gt;
				&lt;div class="title"&gt;Choose a DB Table or Attribute&lt;/div&gt;
				&lt;div class="contents"&gt;
					&lt;div class="db_broker single_broker hidden"&gt;
						&lt;label&gt;DB Broker:&lt;/label&gt;
						&lt;select onChange="updateDBDrivers(this)"&gt;
							&lt;option&gt;&lt;/option&gt;
							&lt;option selected&gt;dbdata&lt;/option&gt;
						&lt;/select&gt;
					&lt;/div&gt;
					&lt;div class="db_driver" &gt;
						&lt;label&gt;DB Driver:&lt;/label&gt;
						&lt;select onChange="updateDBTables(this)"&gt;
							&lt;option&gt;&lt;/option&gt;
							&lt;option selected&gt;mysql&lt;/option&gt;
							&lt;option&gt;sqlsvr&lt;/option&gt;
							&lt;option&gt;postgrges&lt;/option&gt;
						&lt;/select&gt;
					&lt;/div&gt;
					&lt;div class="type hidden" &gt;
						&lt;label&gt;Type:&lt;/label&gt;
						&lt;select onChange="updateDBTables(this)"&gt;
							&lt;option value="db" &gt;From DB Server&lt;/option&gt;
							&lt;option value="diagram" selected&gt;From DB Diagram&lt;/option&gt;
						&lt;/select&gt;
					&lt;/div&gt;
					&lt;div class="db_table" &gt;
						&lt;label&gt;DB Table:&lt;/label&gt;
						&lt;select onChange="updateDBAttributes(this)"&gt;&lt;/select&gt;
						&lt;span class="icon refresh" onClick="refreshDBTables(this)"&gt;&lt;/span&gt;
					&lt;/div&gt;
					&lt;div class="db_attribute" &gt;
						&lt;label&gt;DB Attribute:&lt;/label&gt;
						&lt;select&gt;&lt;/select&gt;
						&lt;span class="icon refresh" onClick="refreshDBAttributes(this)"&gt;&lt;/span&gt;
					&lt;/div&gt;
				&lt;/div&gt;
				&lt;div class="button"&gt;
					&lt;input type="button" value="update" onClick="MyFancyPopup.settings.updateFunction(this)" /&gt;
				&lt;/div&gt;
			&lt;/div&gt;
			
			&lt;div class="data_access_obj with_top_bar_section"&gt;
				&lt;div class="relationships"&gt;
					&lt;div class="rels"&gt;
						&lt;div class="relationship"&gt;
							&lt;div class="rel_type"&gt;
								&lt;label&gt;Relationship Type:&lt;/label&gt;
								&lt;select onChange="updateRelationshipType(this, rand_number);"&gt;
									&lt;option &gt;insert&lt;/option&gt;
									&lt;option &gt;update&lt;/option&gt;
									&lt;option &gt;delete&lt;/option&gt;
									&lt;option selected&gt;select&lt;/option&gt;
									&lt;option &gt;procedure&lt;/option&gt;
								&lt;/select&gt;
							&lt;/div&gt;
							&lt;div style="float:none; clear:both;"&gt;&lt;/div&gt;
							
							&lt;?php echo getQueryHtml($rand_number, $default_sql); ?&gt;
						&lt;/div&gt;
					&lt;/div&gt;
				&lt;/div&gt;
			&lt;/div&gt;
		&lt;/div&gt;
	&lt;/div&gt;
&lt;/body&gt;
&lt;/html&gt;
		</textarea>
	</div>
</div>

