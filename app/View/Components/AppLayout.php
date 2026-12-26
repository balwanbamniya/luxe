<?php

declare(strict_types=1);

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AppLayout extends Component
{
    public function __construct(
        public ?string $title = null,
        public ?string $description = null,
        public ?string $canonical = null,
        public ?string $ogImage = null,
        public string $ogType = 'website',
        public string $robots = 'index, follow',
    ) {}

    public function render(): View
    {
        return view('layouts.app');
    }
}
