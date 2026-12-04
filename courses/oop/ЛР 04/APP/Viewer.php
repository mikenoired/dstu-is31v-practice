<?php
declare(strict_types=1);

final class Viewer extends User
{
    public function stateYourRole(): string
    {
        return 'viewer';
    }
}
