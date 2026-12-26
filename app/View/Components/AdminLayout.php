<?php

declare(strict_types=1);

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AdminLayout extends Component
{
    public function __construct(
        public string $title = 'Atelier Administration',
        public ?string $heading = null,
    ) {}

    public function render(): View
    {
        return view('layouts.admin');
    }
}
