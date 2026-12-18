<?php

use App\Models\AppNotification;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Log;

if (! function_exists('setting')) {
    function setting(string $key, string $default = ''): string
    {
        return SiteSetting::valueFor($key, $default);
    }
}

if (! function_exists('image_url')) {
    function image_url(?string $path, string $fallback = 'images/placeholder.svg'): string
    {
        if (! $path) {
            return asset($fallback);
        }

        foreach (['http://', 'https://', '//'] as $prefix) {
            if (str_starts_with($path, $prefix)) {
                return $path;
            }
        }

        if (str_starts_with($path, 'uploads/')) {
            return asset('storage/'.$path);
        }

        return asset(ltrim($path, '/'));
    }
}

if (! function_exists('video_url')) {
    function video_url(?string $path): string
    {
        if ($path === null || $path === '') {
            return '';
        }

        foreach (['http://', 'https://', '//'] as $prefix) {
            if (str_starts_with($path, $prefix)) {
                return $path;
            }
        }

        if (str_starts_with($path, 'uploads/')) {
            return asset('storage/'.$path);
        }

        return asset(ltrim($path, '/'));
    }
}

if (! function_exists('video_embed_url')) {
    function video_embed_url(?string $url): string
    {
        $url = video_url($url);

        if ($url === '') {
            return '';
        }

        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([\w-]{11})/', $url, $matches)) {
            return 'https://www.youtube-nocookie.com/embed/'.$matches[1];
        }

        if (preg_match('/vimeo\.com\/(?:video\/)?(\d+)/', $url, $matches)) {
            return 'https://player.vimeo.com/video/'.$matches[1];
        }

        return $url;
    }
}

if (! function_exists('is_embed_video')) {
    function is_embed_video(string $url): bool
    {
        return str_contains($url, 'youtube-nocookie.com/embed/') || str_contains($url, 'player.vimeo.com/video/');
    }
}

if (! function_exists('money')) {
    function money(?string $amount): string
    {
        if ($amount === null || $amount === '') {
            return 'On request';
        }

        return '₹'.number_format((float) $amount, 0);
    }
}

if (! function_exists('pretty_date')) {
    function pretty_date($date, string $format = 'd M Y'): string
    {
        if (! $date) {
            return 'To be announced';
        }

        return \Carbon\Carbon::parse($date)->format($format);
    }
}

if (! function_exists('table_cell')) {
    function table_cell($item, array $column): string
    {
        $key = $column['key'] ?? 'id';
        $value = data_get($item, $key);
        $format = $column['format'] ?? 'text';

        return match ($format) {
            'image' => '<img src="'.e(image_url($value)).'" alt="" class="table-thumb" loading="lazy">',
            'bool' => $value
                ? '<span class="badge badge-success">Active</span>'
                : '<span class="badge badge-muted">Inactive</span>',
            'date' => $value ? e(pretty_date($value)) : '—',
            'datetime' => $value ? e(\Carbon\Carbon::parse($value)->format('d M Y, h:i A')) : '—',
            'money' => e(money($value)),
            'rating' => str_repeat('★', (int) $value).str_repeat('☆', 5 - (int) $value),
            'status' => '<span class="badge badge-'.e(strtolower((string) $value)).'">'.e(ucfirst((string) $value)).'</span>',
            'lines' => nl2br(e(is_array($value) ? implode("\n", $value) : (string) $value)),
            default => e(\Illuminate\Support\Str::limit(strip_tags((string) $value), (int) ($column['limit'] ?? 70))),
        };
    }
}

if (! function_exists('active_nav')) {
    function active_nav(string ...$patterns): string
    {
        foreach ($patterns as $pattern) {
            if (request()->is($pattern)) {
                return 'active';
            }
        }

        return '';
    }
}

if (! function_exists('queue_notification')) {
    function queue_notification(string $title, string $message, string $channel = 'in_app', ?string $recipient = null, $notifiable = null): AppNotification
    {
        $notification = AppNotification::create([
            'title' => $title,
            'message' => $message,
            'channel' => $channel,
            'recipient' => $recipient,
            'status' => 'sent',
            'notifiable_type' => $notifiable ? $notifiable->getMorphClass() : null,
            'notifiable_id' => $notifiable?->getKey(),
            'sent_at' => now(),
        ]);

        Log::info("Notification [{$channel}]: {$title} - {$message}");

        return $notification;
    }
}

if (! function_exists('available_slots')) {
    function available_slots(): array
    {
        return ['10:00 AM', '11:30 AM', '1:00 PM', '3:00 PM', '5:00 PM', '7:00 PM'];
    }
}
