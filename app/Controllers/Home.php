<?php

namespace App\Controllers;

use App\Libraries\PortfolioTeam;

class Home extends BaseController
{
    public function index()
    {
        $team = new PortfolioTeam();

        return view('home', [
            'title' => 'Home',
            'members' => $team->getMembers()
        ]);
    }
}