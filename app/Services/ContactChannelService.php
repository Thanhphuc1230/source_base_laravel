<?php

namespace App\Services;

use App\Models\ContactChannel;
use App\Repositories\Interfaces\ContactChannelRepositoryInterface;
use App\View\Composers\FrontendComposer;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ContactChannelService
{
    public function __construct(
        protected ContactChannelRepositoryInterface $repository,
        protected ImageService $imageService
    ) {}

    public function getAllOrdered(): Collection
    {
        return $this->repository->getAllOrdered();
    }

    public function getActiveOrdered(): Collection
    {
        return $this->repository->getActiveOrdered();
    }

    public function create(Request $request, array $validated): ContactChannel
    {
        return DB::transaction(function () use ($request, $validated) {
            $avatarPath = null;
            if ($request->hasFile('avatar')) {
                $avatarPath = $this->imageService->saveImage($request, 'contact-channel', 'avatar', [
                    'convertToWebp' => true,
                    'quality' => 85,
                ]);
            }

            $channel = $this->repository->create([
                'uuid' => (string) Str::uuid(),
                'name' => $validated['name'],
                'type' => $validated['type'],
                'value' => trim($validated['value']),
                'avatar' => $avatarPath,
                'icon_class' => $validated['icon_class'] ?? null,
                'bg_color' => $validated['bg_color'] ?? $this->defaultColorForType($validated['type']),
                'pulse' => (bool) ($validated['pulse'] ?? false),
                'open_new_tab' => (bool) ($validated['open_new_tab'] ?? true),
                'stt' => $this->repository->getMaxOrder() + 1,
                'status' => (bool) ($validated['status'] ?? true),
            ]);

            $this->flushCache();

            return $channel;
        });
    }

    public function update(Request $request, string $uuid, array $validated): bool
    {
        $channel = $this->repository->findByUuid($uuid);
        if (! $channel) {
            return false;
        }

        return DB::transaction(function () use ($request, $channel, $validated) {
            $data = [
                'name' => $validated['name'],
                'type' => $validated['type'],
                'value' => trim($validated['value']),
                'icon_class' => $validated['icon_class'] ?? null,
                'bg_color' => $validated['bg_color'] ?? $channel->bg_color,
                'pulse' => (bool) ($validated['pulse'] ?? false),
                'open_new_tab' => (bool) ($validated['open_new_tab'] ?? true),
            ];

            if ($request->boolean('remove_avatar')) {
                $this->deletePhysicalAvatar($channel->getRawOriginal('avatar'));
                $data['avatar'] = null;
            } elseif ($request->hasFile('avatar')) {
                $this->deletePhysicalAvatar($channel->getRawOriginal('avatar'));
                $data['avatar'] = $this->imageService->saveImage($request, 'contact-channel', 'avatar', [
                    'convertToWebp' => true,
                    'quality' => 85,
                ]);
            }

            $updated = $channel->update($data);
            $this->flushCache();

            return $updated;
        });
    }

    public function toggleStatus(string $uuid, int $status): bool
    {
        $channel = $this->repository->findByUuid($uuid);
        if (! $channel) {
            return false;
        }

        $updated = $channel->update(['status' => (bool) $status]);
        $this->flushCache();

        return $updated;
    }

    public function reorder(array $uuids): void
    {
        DB::transaction(function () use ($uuids) {
            $this->repository->updateOrderByUuids($uuids);
        });

        $this->flushCache();
    }

    public function delete(string $uuid): bool
    {
        $channel = $this->repository->findByUuid($uuid);
        if (! $channel) {
            return false;
        }

        return DB::transaction(function () use ($channel) {
            $this->deletePhysicalAvatar($channel->getRawOriginal('avatar'));
            $deleted = (bool) $channel->delete();
            $this->flushCache();

            return $deleted;
        });
    }

    protected function deletePhysicalAvatar(?string $relativePath): void
    {
        if (empty($relativePath)) {
            return;
        }

        $cleanPath = ltrim($relativePath, '/');
        if (! str_starts_with($cleanPath, 'uploads/contact-channel/')) {
            return;
        }

        $fullPath = public_path($cleanPath);
        if (File::exists($fullPath) && File::isFile($fullPath)) {
            File::delete($fullPath);
        }
    }

    protected function defaultColorForType(string $type): string
    {
        return match ($type) {
            'phone' => '#dc2626',
            'zalo' => '#0084ff',
            'messenger' => '#006aff',
            'email' => '#0f172a',
            default => '#2563eb',
        };
    }

    protected function flushCache(): void
    {
        CacheService::forgetTags(['system', 'frontend']);
        CacheService::forget('system', 'frontend_contact_channels_data');
        FrontendComposer::flushMemoryCache();
    }
}
