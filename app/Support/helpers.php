<?php
declare(strict_types=1);

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('url_for')) {
    function url_for(string $path, array $query = []): string
    {
        if ($query === []) {
            return $path;
        }

        return $path . '?' . http_build_query($query);
    }
}

if (!function_exists('selected')) {
    function selected(string $value, string $current): string
    {
        return $value === $current ? ' selected' : '';
    }
}

if (!function_exists('checked')) {
    function checked(bool $flag): string
    {
        return $flag ? ' checked' : '';
    }
}

if (!function_exists('format_datetime')) {
    function format_datetime(?string $value): string
    {
        if ($value === null || $value === '') {
            return '—';
        }

        $timestamp = strtotime($value);
        if ($timestamp === false) {
            return e($value);
        }

        return date('Y-m-d H:i', $timestamp);
    }
}

if (!function_exists('format_date_only')) {
    function format_date_only(?string $value): string
    {
        if ($value === null || $value === '') {
            return '—';
        }

        $timestamp = strtotime($value);
        if ($timestamp === false) {
            return e($value);
        }

        return date('Y-m-d', $timestamp);
    }
}

if (!function_exists('badge_class')) {
    function badge_class(string $value): string
    {
        return match ($value) {
            'online', 'deployed', 'acknowledged', 'resolved', 'active' => 'badge badge-success',
            'warning', 'snoozed', 'pending' => 'badge badge-warning',
            'offline', 'failed', 'critical', 'blocked' => 'badge badge-danger',
            default => 'badge badge-neutral',
        };
    }
}

if (!function_exists('severity_badge')) {
    function severity_badge(string $value): string
    {
        return match (strtolower($value)) {
            'info' => 'badge badge-info',
            'warning' => 'badge badge-warning',
            'critical' => 'badge badge-danger',
            default => 'badge badge-neutral',
        };
    }
}

if (!function_exists('menu_label')) {
    function menu_label(string $role): string
    {
        return match ($role) {
            'super-admin' => 'Super Admin',
            'admin' => 'Admin',
            'technician' => 'Technician',
            'viewer' => 'Read-Only Viewer',
            default => 'Visitor',
        };
    }
}

if (!function_exists('short_number')) {
    function short_number(int $value): string
    {
        return number_format($value);
    }
}

