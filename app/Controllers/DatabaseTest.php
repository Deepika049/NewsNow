<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Database;

class DatabaseTest extends Controller
{
    public function index()
    {
        try {
            $db = Database::connect();

            $db->initialize();

            echo "SUCCESS! NewsNow database connected.";

        } catch (\Throwable $e) {
            echo "Database connection failed: " . $e->getMessage();
        }
    }
}
