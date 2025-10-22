<?php

class Database {
	private static $instance = null;

	public static function getConnection() {
		if (self::$instance === null) {
			try {
				self::$instance = new PDO("mysql:host=localhost;dbname=todo_mvc;charset=utf8mb4", "root", "");
				self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
				self::$instance->exec("SET NAMES 'utf8mb4'");
			} catch (PDOException $e) {
				die('Database connection error: ' . $e->getMessage());
			}
		}
		return self::$instance;
	}
}
