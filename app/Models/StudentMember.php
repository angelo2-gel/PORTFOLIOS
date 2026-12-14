<?php


namespace App\Models;

class StudentMember extends TeamMember
{
    public function getRole()
    {
        return 'Portfolio Team Member';
    }
}
