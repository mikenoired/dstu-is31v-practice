<?php
declare(strict_types=1);

class Student extends User
{
    private int $scholarship = 0;
    private int $course = 1;

    public function setScholarship(int $scholarship): void
    {
        $this->scholarship = $scholarship;
    }

    public function getScholarship(): int
    {
        return $this->scholarship;
    }

    public function setCourse(int $course): void
    {
        $this->course = $course;
    }

    public function getCourse(): int
    {
        return $this->course;
    }
}
