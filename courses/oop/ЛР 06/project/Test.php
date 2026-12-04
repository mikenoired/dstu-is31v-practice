<?php
declare(strict_types=1);

namespace Project;

use Core\Admin\Model;
use Core\Users\Storage\Data;

final class Test
{
    public readonly Model $model;
    public readonly Data $data;

    public function __construct()
    {
        $this->model = new Model();
        $this->data = new Data();
    }
}
