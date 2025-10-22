<?php
class Controller {
    protected function view($page, $data = []) {
        // extract variabel array jadi variabel biasa
        extract($data);

        // tentukan file view
        $viewFile = __DIR__ . "/../views/page/" . $page . ".php";

        if (file_exists($viewFile)) {
            include $viewFile;
        } else {
            echo "View '$page' tidak ditemukan.";
        }
    }
}
