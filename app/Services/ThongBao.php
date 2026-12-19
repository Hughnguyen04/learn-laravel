<?php

namespace App\Services;

class ThongBao
{
    private $so;
    public function __construct()
    {
        $this->so = rand(1, 100);
    }
    // Class implementation
    public function index()
    {
        // Method implementation
        return $this->so;
    }
}
