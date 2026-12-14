<?php

namespace App\Controllers;

use App\Libraries\PortfolioTeam;

class Developer extends BaseController
{
    public function index()
    {
        $team = new PortfolioTeam();
        $data['members'] = $team->getMembers();

        return view('portfolio/developer', $data);
    }
}
