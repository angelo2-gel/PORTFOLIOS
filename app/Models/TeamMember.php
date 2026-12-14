<?php

namespace App\Models;


class TeamMember
{
    private $name;
    private $course;
    private $role;
    private $bio;
    private $skills;
    private $initials;

    public function __construct(
        $name,
        $course,
        $role,
        $bio,
        $skills,
        $initials
    ) {
        $this->name = $name;
        $this->course = $course;
        $this->role = $role;
        $this->bio = $bio;
        $this->skills = $skills;
        $this->initials = $initials;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getCourse()
    {
        return $this->course;
    }

    public function getRole()
    {
        return $this->role;
    }

    public function getBio()
    {
        return $this->bio;
    }

    public function getSkills()
    {
        return $this->skills;
    }

    public function getInitials()
    {
        return $this->initials;
    }
}
