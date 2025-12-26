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

include_once dirname(__DIR__) . "/lib/app.php";

$tables = array(

    "product" => array(
        "product_id" => array(
            "name" => "product_id",
            "type" => "bigint",
            "length" => 20,
            "primary_key" => true,
            "auto_increment" => true
        ),
        "product_type_id" => array(
            "name" => "product_type_id",
            "type" => "int",
            "length" => 11,
            "null" => false
        ),
        "name" => array(
            "name" => "name",
            "type" => "varchar",
            "length" => 255,
            "null" => false
        ),
        "price" => array(
            "name" => "price",
            "type" => "decimal",
            "length" => "10,2",
            "null" => false
        ),
        "created_at" => array(
            "name" => "created_at",
            "type" => "datetime",
            "null" => false
        )
    ),

    "client" => array(
        "client_id" => array(
            "name" => "client_id",
            "type" => "bigint",
            "length" => 20,
            "primary_key" => true,
            "auto_increment" => true
        ),
        "name" => array(
            "name" => "name",
            "type" => "varchar",
            "length" => 255,
            "null" => false
        ),
        "email" => array(
            "name" => "email",
            "type" => "varchar",
            "length" => 255,
            "unique" => true,
            "null" => false
        ),
        "created_at" => array(
            "name" => "created_at",
            "type" => "datetime",
            "null" => false
        )
    ),

    "product_type" => array(
        "product_type_id" => array(
            "name" => "product_type_id",
            "type" => "int",
            "length" => 11,
            "primary_key" => true,
            "auto_increment" => true
        ),
        "name" => array(
            "name" => "name",
            "type" => "varchar",
            "length" => 100,
            "unique" => true,
            "null" => false
        ),
        "description" => array(
            "name" => "description",
            "type" => "text",
            "null" => true
        )
    ),

    "sale" => array(
        "sale_id" => array(
            "name" => "sale_id",
            "type" => "bigint",
            "length" => 20,
            "primary_key" => true,
            "auto_increment" => true
        ),
        "client_id" => array(
            "name" => "client_id",
            "type" => "bigint",
            "length" => 20,
            "null" => false
        ),
        "product_id" => array(
            "name" => "product_id",
            "type" => "bigint",
            "length" => 20,
            "null" => false
        ),
        "quantity" => array(
            "name" => "quantity",
            "type" => "int",
            "length" => 11,
            "null" => false
        ),
        "total_price" => array(
            "name" => "total_price",
            "type" => "decimal",
            "length" => "10,2",
            "null" => false
        ),
        "sale_date" => array(
            "name" => "sale_date",
            "type" => "datetime",
            "null" => false
        )
    )
);
?>
