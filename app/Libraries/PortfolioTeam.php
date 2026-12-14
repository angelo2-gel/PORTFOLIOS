<?php

namespace App\Libraries;

use App\Models\TeamMember;
use App\Models\StudentMember;
use App\Models\PortfolioInterface;

class PortfolioTeam implements PortfolioInterface
{
    public function getMembers()
    {
        return [
            new StudentMember(
                'Carandang, Angelo T.',
                'BS Information Systems',
                'Home and OOP Developer',
                'Interested in programming, web development, and system design.',
                ['PHP', 'HTML', 'CSS', 'JavaScript', 'MySQL'],
                'AC'
            ),

            new StudentMember(
                'Rayos, Reric Allen C.',
                'BS Information Systems',
                'About and Developer Info',
                'Interested in technology, website development, and creating useful systems.',
                ['HTML', 'CSS', 'PHP', 'JavaScript'],
                'RR'
            ),

            new StudentMember(
                'Mcapia, Rachel L.',
                'BS Information Systems',
                'Contact and School Page',
                'Interested in programming, teamwork, and learning new technologies.',
                ['HTML', 'CSS', 'PHP', 'MySQL'],
                'RM'
            )
        ];
    }
}
