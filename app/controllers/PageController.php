<?php

class PageController
{

    public function home()
    {
        require __DIR__ . '/../views/pages/home.php';
    }


    public function about()
    {
        require __DIR__ . '/../views/pages/about.php';
    }

    public function leadership()
    {
        require __DIR__ . '/../views/pages/leadership.php';
    }

    public function projects()
    {
        echo "<h1>Projects Page Working</h1>";
    }

    public function contact()
    {
        require __DIR__ . '/../views/pages/contact.php';
    }

    public function careers()
    {
        require __DIR__ . '/../views/pages/careers.php';
    }
    public function login()
    {
        require __DIR__ . '/../views/pages/login.php';
    }
}
