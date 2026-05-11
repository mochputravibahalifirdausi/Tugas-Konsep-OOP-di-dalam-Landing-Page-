<?php

class HomeController {

    public function index() {

        $albums = [
            [
                "nama" => "Positions",
                "harga" => "Rp 350.000",
                "gambar" => "album1.jpg"
            ],
            [
                "nama" => "Thank U, Next",
                "harga" => "Rp 300.000",
                "gambar" => "album2.jpg"
            ],
            [
                "nama" => "Sweetener",
                "harga" => "Rp 400.000",
                "gambar" => "album3.jpg"
            ]
        ];

        require_once 'views/header.php';
        require_once 'views/home.php';
        require_once 'views/footer.php';
    }
}