<?php
declare(strict_types=1);

final class Admin extends User
{
    public function stateYourRole(): string
    {
        return 'admin';
    }
}
