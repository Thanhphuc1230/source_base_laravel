<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ContactChannelRequest;
use App\Models\ContactChannel;
use App\Services\ContactChannelService;
use Illuminate\Http\Request;

class ContactChannelController extends Controller
{
    public function __construct(
        protected ContactChannelService $contactChannelService
    ) {}

    public function index()
    {
        $channels = $this->contactChannelService->getAllOrdered();

        return view('admin.modules.contact-channel.index', [
            'channels' => $channels,
            'types' => ContactChannel::TYPES,
        ]);
    }

    public function store(ContactChannelRequest $request)
    {
        $this->contactChannelService->create($request, $request->validated());

        return redirect()
            ->route('admin.contact-channel.index')
            ->with('success', 'Đã thêm kênh liên hệ nổi mới thành công.');
    }

    public function update(ContactChannelRequest $request, string $uuid)
    {
        $updated = $this->contactChannelService->update($request, $uuid, $request->validated());

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => $updated]);
        }

        return redirect()
            ->route('admin.contact-channel.index')
            ->with(
                $updated ? 'success' : 'error',
                $updated ? 'Cập nhật kênh liên hệ thành công.' : 'Không tìm thấy kênh liên hệ cần cập nhật.'
            );
    }

    public function status(string $uuid, int $status)
    {
        $updated = $this->contactChannelService->toggleStatus($uuid, $status);

        return response()->json(['success' => $updated]);
    }

    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'order' => ['required', 'array', 'min:1'],
            'order.*' => ['required', 'string'],
        ]);

        $this->contactChannelService->reorder($validated['order']);

        return response()->json(['success' => true]);
    }

    public function destroy(Request $request, string $uuid)
    {
        $deleted = $this->contactChannelService->delete($uuid);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => $deleted]);
        }

        return redirect()
            ->route('admin.contact-channel.index')
            ->with(
                $deleted ? 'success' : 'error',
                $deleted ? 'Đã xóa kênh liên hệ thành công.' : 'Không tìm thấy kênh liên hệ cần xóa.'
            );
    }
}
