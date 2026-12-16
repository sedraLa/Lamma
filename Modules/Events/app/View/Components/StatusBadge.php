<?php

namespace Modules\Events\View\Components;

use Illuminate\View\Component;

class StatusBadge extends Component
{
    public string $label;
    public string $color;

    public function __construct(public string $status)
    {
        [$this->label, $this->color] = match ($status) {
            'draft'       => ['مسودة',    '#6b7280'],
            'published'   => ['منشور',    '#16a34a'],
            'full'        => ['مكتمل',    '#d97706'],
            'cancelled'   => ['ملغى',     '#dc2626'],
            'ended'       => ['انتهى',    '#9ca3af'],
            'confirmed'   => ['مؤكد',     '#16a34a'],
            'waitlisted'  => ['قائمة انتظار', '#d97706'],
            'attended'    => ['حضر',      '#2563eb'],
            'no_show'     => ['لم يحضر',  '#9ca3af'],
            default       => [$status,    '#6b7280'],
        };
    }

    public function render()
    {
        return view('events::components.status-badge');
    }
}
