<?php

namespace Database\Seeders;

use App\Models\ContactChannel;
use App\Models\System;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ContactChannelSeeder extends Seeder
{
    public function run(): void
    {
        if (ContactChannel::count() > 0) {
            return;
        }

        $system = System::first();
        $phone = $system->phone ?? '0900 000 000';
        $zalo = $system->zalo ?: $phone;

        $defaults = [
            [
                'uuid' => (string) Str::uuid(),
                'name' => 'Hotline: '.$phone,
                'type' => 'phone',
                'value' => $phone,
                'avatar' => null,
                'icon_class' => 'fas fa-phone-volume',
                'bg_color' => '#dc2626',
                'pulse' => true,
                'open_new_tab' => false,
                'stt' => 1,
                'status' => true,
            ],
            [
                'uuid' => (string) Str::uuid(),
                'name' => 'Chat Zalo tư vấn',
                'type' => 'zalo',
                'value' => $zalo,
                'avatar' => null,
                'icon_class' => 'fas fa-comment-dots',
                'bg_color' => '#0084ff',
                'pulse' => false,
                'open_new_tab' => true,
                'stt' => 2,
                'status' => true,
            ],
        ];

        foreach ($defaults as $item) {
            ContactChannel::create($item);
        }
    }
}
