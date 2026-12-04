<?php
declare(strict_types=1);

abstract class User
{
    protected string $username = '';

    public function setUsername(string $username): void
    {
        $this->username = $username;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    abstract public function stateYourRole(): string;
}
