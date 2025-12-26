
if (typeof is_global_db_diagram_common_file_already_included == "undefined") {
	var is_global_db_diagram_common_file_already_included = 1;

	function removeTableConnectionFromConnectionProperties(btn) {
		var WF = myWFObj.getTaskFlowChart();
		var selected_connection_properties = $(btn).closest("#" + WF.Property.selected_connection_properties_id);
		var connection_id = selected_connection_properties.attr("connection_id");
		WF.Property.hideSelectedConnectionProperties();
		if (connection_id) WF.TaskFlow.deleteConnection(connection_id);
	}

	function onTableConnectionDrop(conn) {
		if (conn.sourceId == conn.targetId) {
			var connector_type = conn.connection.connector.type;
			if (connector_type == "Flowchart") {
				var connection = conn.connection;
				connection.setParameter("connection_exit_type", "StateMachine");
				myWFObj.getTaskFlowChart().TaskFlow.setNewConnectionConnector(connection);
			}
		}
		return true;
	}

	function prepareTasksTableConnections() {
		var connections = myWFObj.getTaskFlowChart().TaskFlow.getConnections();
		for (var i = 0; i < connections.length; i++) getConfiguredTaskTableConnection(connections[i]);
	}

	function getConfiguredTaskTableConnection(conn) {
		var WF = myWFObj.getTaskFlowChart();
		var conn_overlay = conn.getParameter("connection_exit_overlay");
		if (conn_overlay == "One To Many") {
			var new_conn = WF.TaskFlow.flipConnection(conn.id);
			if (new_conn) {
				WF.TaskFlow.changeConnectionOverlayType(new_conn, "Many To One");
				var conn_connector = conn.getParameter("connection_exit_type");
				WF.TaskFlow.changeConnectionConnectorType(new_conn, conn_connector);
				var aux = WF.TaskFlow.connections_properties[new_conn.id]["source_columns"];
				WF.TaskFlow.connections_properties[new_conn.id]["source_columns"] = WF.TaskFlow.connections_properties[new_conn.id]["target_columns"];
				WF.TaskFlow.connections_properties[new_conn.id]["target_columns"] = aux;
				return new_conn;
			}
		}
		return conn;
	}

	function isTaskTableLabelValid(label_obj, task_id, ignore_msg) {
		var valid = false;
		var is_repeated = false;
		if (label_obj.label && label_obj.label.length > 0) {
			var valid = inputTextContainsRegex(label_obj.label, /^[\w\.\u00C0-\u00D6\u00D8-\u00F6\u00F8-\u024F\u1EBD\u1EBC]+$/gi);
			if (valid) valid = inputTextContainsAtLeastOneLetter(label_obj.label);
			if (valid) valid = inputTextContainsRegex(label_obj.label, /^[^\.]/);
			if (valid) {
				is_repeated = isTaskLabelRepeated(label_obj, task_id, ignore_msg);
				valid = is_repeated == false;
			}
			if (valid) isTaskTableNameAdvisable(label_obj.label);
		}
		if (!valid) {
			var msg = (is_repeated ? "\n" : "") + "Invalid label. Please choose a different label.\nOnly this characters are allowed: a-z, A-Z, 0-9, '_', '.' and you must have at least 1 letter.\nNote that by adding the '.' char you are adding a schema to your table.";
			myWFObj.getTaskFlowChart().StatusMessage.showError(msg);
		}
		return valid;
	}

	function isTaskTableNameAdvisable(name) {
		if (name) {
			var normalized = ("" + name);
			if (typeof normalized.normalize == "function") normalized = normalized.normalize("NFD");
			normalized = normalized.replace(/[\u0300-\u036f]/g, "");
			if (name != normalized) myWFObj.getTaskFlowChart().StatusMessage.showError("Is NOT advisable to add names with accents and with non-standard characters. Please try to only use A-Z 0-9 and '_'.");
		}
	}

	function normalizeTaskTableName(name) {
		return name ? ("" + name).replace(/(^\s+|\s+$)/g, "").replace(/\n/g, "").replace(/[ \-]+/g, "_").match(/[\w\.\u00C0-\u00D6\u00D8-\u00F6\u00F8-\u024F\u1EBD\u1EBC]+/gi).join("") : name;
	}

	function resizeTableTaskBasedOnAttributes(task_id) {
		var WF = myWFObj.getTaskFlowChart();
		var task = WF.TaskFlow.getTaskById(task_id);
		var items = task.find(" > ." + WF.TaskFlow.task_eps_class_name + " ." + WF.TaskFlow.task_ep_class_name + " .table_attr .name p");
		var name_elm = null;
		var n = "";
		$.each(items, function(idx, item) {
			item = $(item);
			name_elm = item.parent();
			var str = item.text();
			n = n.length < ("" + str).length ? str : n;
		});
		if (name_elm) {
			var span = document.createElement("SPAN");
			span = $(span);
			span.html(n);
			span.css("font-size", name_elm.css("font-size"));
			$('body').append(span);
			var diff = span.width() - name_elm.width();
			span.remove();
			if (diff > 0) {
				task.css("width", (parseInt(task.css("width")) + diff + 5) + "px");
				WF.TaskFlow.repaintTask(task);
			}
		}
	}
}
