@extends('admin.master')
@section('module', 'Liên hệ')
@section('action', 'Nút Liên Hệ Nổi (Kéo & Thả)')
@section('content')
    <div class="page-content">
        <div class="container-fluid">
            @include('admin.partials.error-banner')
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row g-4">
                <!-- Left Column: Add New Floating Contact Channel -->
                <div class="col-lg-5 col-xl-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0"><i class="ri-add-circle-line me-1 text-primary"></i> Thêm nút liên hệ nổi</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.contact-channel.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold mb-1">Tên hiển thị (Tooltip) <span class="text-danger">*</span></label>
                                    <input type="text" name="name" value="{{ old('name') }}" class="form-control" style="height: 38px;" placeholder="VD: Hotline tư vấn, Chat Zalo..." required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold mb-1">Loại kênh <span class="text-danger">*</span></label>
                                    <select name="type" id="create-channel-type" class="form-select" style="height: 38px;" required>
                                        @foreach($types as $typeKey => $typeLabel)
                                            <option value="{{ $typeKey }}" {{ old('type') === $typeKey ? 'selected' : '' }}>{{ $typeLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold mb-1">Số điện thoại / Email / Đường dẫn <span class="text-danger">*</span></label>
                                    <input type="text" name="value" value="{{ old('value') }}" class="form-control" style="height: 38px;" placeholder="VD: 0901234567 hoặc https://m.me/..." required>
                                    <small class="text-muted">Với Hotline/Zalo chỉ cần nhập SĐT, hệ thống tự động tạo link <code>tel:</code> / <code>zalo.me</code>.</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold mb-1">Ảnh Avatar / Icon tùy chỉnh (Tùy chọn)</label>
                                    <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control" style="height: 38px;">
                                    <small class="text-muted">Nếu tải ảnh lên sẽ hiển thị ảnh tròn thay cho icon mặc định (tự nén WebP, tối đa 2MB).</small>
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-7">
                                        <label class="form-label small fw-semibold mb-1">Icon Class (FontAwesome)</label>
                                        <input type="text" name="icon_class" id="create-icon-class" value="{{ old('icon_class', 'fas fa-phone-volume') }}" class="form-control" style="height: 38px;" placeholder="fas fa-phone-volume">
                                    </div>
                                    <div class="col-5">
                                        <label class="form-label small fw-semibold mb-1">Màu nền nút</label>
                                        <input type="color" name="bg_color" id="create-bg-color" value="{{ old('bg_color', '#dc2626') }}" class="form-control form-control-color w-100" style="height: 38px;">
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap gap-3 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="pulse" value="1" id="create-pulse" style="accent-color: #2563eb;" {{ old('pulse') ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="create-pulse">Hiệu ứng rung / sóng</label>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="open_new_tab" value="1" id="create-new-tab" style="accent-color: #2563eb;" checked>
                                        <label class="form-check-label small" for="create-new-tab">Mở tab mới</label>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="status" value="1" id="create-status" style="accent-color: #2563eb;" checked>
                                        <label class="form-check-label small" for="create-status">Hiển thị</label>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100" style="height: 38px;">
                                    <i class="ri-add-line me-1"></i> Thêm nút liên hệ
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Right Column: SortableJS Floating Contact List -->
                <div class="col-lg-7 col-xl-8">
                    <div class="card">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <div>
                                <h5 class="card-title mb-0"><i class="ri-drag-move-2-line me-1 text-primary"></i> Danh sách nút liên hệ góc phải (Kéo & Thả để sắp xếp)</h5>
                                <small class="text-muted">Thứ tự từ trên xuống dưới tương ứng vị trí hiển thị ngoài website. Tự động lưu & xóa cache.</small>
                            </div>
                            <span id="channel-reorder-status" class="badge bg-success-subtle text-success d-none">Đã lưu thứ tự</span>
                        </div>
                        <div class="card-body">
                            <div id="contact-channels-sortable" class="d-flex flex-column gap-3">
                                @forelse($channels as $channel)
                                    <div class="card border shadow-none mb-0 contact-channel-item" data-uuid="{{ $channel->uuid }}">
                                        <div class="card-body p-3">
                                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                                                <div class="d-flex align-items-center gap-3">
                                                    <span class="drag-handle text-muted" style="cursor: grab;" title="Kéo để đổi vị trí">
                                                        <i class="ri-drag-move-2-line fs-18"></i>
                                                    </span>
                                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle overflow-hidden text-white flex-shrink-0"
                                                        style="width: 44px; height: 44px; background-color: {{ $channel->bg_color ?: '#2563eb' }};">
                                                        @if($channel->avatar_url)
                                                            <img src="{{ $channel->avatar_url }}" alt="{{ $channel->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                        @else
                                                            <i class="{{ $channel->default_icon_class }} fs-16"></i>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold text-dark">{{ $channel->name }}</div>
                                                        <div class="d-flex align-items-center gap-2 small text-muted">
                                                            <span class="badge bg-light text-dark border">{{ $types[$channel->type] ?? $channel->type }}</span>
                                                            <span>{{ $channel->value }}</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="form-check form-switch mb-0">
                                                        <input class="form-check-input toggle-channel-status" type="checkbox" role="switch"
                                                            data-uuid="{{ $channel->uuid }}"
                                                            style="accent-color: #2563eb;"
                                                            {{ $channel->status ? 'checked' : '' }}>
                                                    </div>
                                                    <button type="button" class="btn btn-sm delete-channel-btn d-inline-flex align-items-center justify-content-center"
                                                        data-uuid="{{ $channel->uuid }}"
                                                        style="width: 32px; height: 32px; border-radius: 5px; background: #f1f5f9; color: #ef4444;" title="Xóa nút liên hệ">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <form action="{{ route('admin.contact-channel.update', $channel->uuid) }}" method="POST" enctype="multipart/form-data" class="row g-2 align-items-end">
                                                @csrf
                                                <div class="col-md-4">
                                                    <label class="form-label small text-muted mb-1">Tên hiển thị</label>
                                                    <input type="text" name="name" value="{{ $channel->name }}" class="form-control" style="height: 38px;" required>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label small text-muted mb-1">Loại kênh</label>
                                                    <select name="type" class="form-select" style="height: 38px;" required>
                                                        @foreach($types as $typeKey => $typeLabel)
                                                            <option value="{{ $typeKey }}" {{ $channel->type === $typeKey ? 'selected' : '' }}>{{ $typeLabel }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-5">
                                                    <label class="form-label small text-muted mb-1">SĐT / Link</label>
                                                    <input type="text" name="value" value="{{ $channel->value }}" class="form-control" style="height: 38px;" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label small text-muted mb-1">Đổi ảnh Avatar / Icon</label>
                                                    <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control" style="height: 38px;">
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label small text-muted mb-1">Icon Class</label>
                                                    <input type="text" name="icon_class" value="{{ $channel->icon_class }}" class="form-control" style="height: 38px;" placeholder="fas fa-phone-volume">
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label small text-muted mb-1">Màu nền</label>
                                                    <input type="color" name="bg_color" value="{{ $channel->bg_color ?: '#2563eb' }}" class="form-control form-control-color w-100" style="height: 38px;">
                                                </div>
                                                <div class="col-md-3 d-flex align-items-center justify-content-end gap-2">
                                                    <div class="form-check mb-0" title="Hiệu ứng sóng">
                                                        <input class="form-check-input" type="checkbox" name="pulse" value="1" id="pulse_{{ $channel->id }}" {{ $channel->pulse ? 'checked' : '' }}>
                                                        <label class="form-check-label small" for="pulse_{{ $channel->id }}">Sóng</label>
                                                    </div>
                                                    <input type="hidden" name="open_new_tab" value="{{ $channel->open_new_tab ? 1 : 0 }}">
                                                    <button type="submit" class="btn btn-primary" style="height: 38px;">
                                                        <i class="ri-save-line me-1"></i> Lưu
                                                    </button>
                                                </div>
                                                @if($channel->avatar_url)
                                                    <div class="col-12">
                                                        <div class="form-check mt-1">
                                                            <input class="form-check-input" type="checkbox" name="remove_avatar" value="1" id="rm_avatar_{{ $channel->id }}">
                                                            <label class="form-check-label small text-danger" for="rm_avatar_{{ $channel->id }}">Xóa ảnh avatar hiện tại (quay lại dùng icon)</label>
                                                        </div>
                                                    </div>
                                                @endif
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center text-muted py-4">
                                        Chưa có nút liên hệ nào. Hãy thêm mới ở cột bên trái (Hotline, Zalo, Messenger...).
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('admin/libs/sortablejs/Sortable.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = '{{ csrf_token() }}';
    const sortableEl = document.getElementById('contact-channels-sortable');
    const reorderStatus = document.getElementById('channel-reorder-status');

    // Auto-fill suggested icon & color when changing type
    const typeSelect = document.getElementById('create-channel-type');
    const iconInput = document.getElementById('create-icon-class');
    const colorInput = document.getElementById('create-bg-color');
    const presets = {
        phone: { icon: 'fas fa-phone-volume', color: '#dc2626' },
        zalo: { icon: 'fas fa-comment-dots', color: '#0084ff' },
        messenger: { icon: 'fab fa-facebook-messenger', color: '#006aff' },
        email: { icon: 'fas fa-envelope', color: '#0f172a' },
        link: { icon: 'fas fa-link', color: '#2563eb' }
    };
    if (typeSelect && iconInput && colorInput) {
        typeSelect.addEventListener('change', function () {
            const p = presets[this.value];
            if (p) {
                iconInput.value = p.icon;
                colorInput.value = p.color;
            }
        });
    }

    if (sortableEl && typeof Sortable !== 'undefined') {
        new Sortable(sortableEl, {
            handle: '.drag-handle',
            animation: 150,
            onEnd: function () {
                const order = Array.from(sortableEl.querySelectorAll('.contact-channel-item'))
                    .map(el => el.dataset.uuid);

                fetch('{{ route('admin.contact-channel.reorder') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ order: order })
                }).then(res => res.json()).then(data => {
                    if (data.success && reorderStatus) {
                        reorderStatus.classList.remove('d-none');
                        setTimeout(() => reorderStatus.classList.add('d-none'), 2000);
                    }
                });
            }
        });
    }

    document.querySelectorAll('.toggle-channel-status').forEach(sw => {
        sw.addEventListener('change', function () {
            const uuid = this.dataset.uuid;
            const status = this.checked ? 1 : 0;
            fetch(`{{ url('admin/contact-channel/status') }}/${uuid}/${status}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            });
        });
    });

    document.querySelectorAll('.delete-channel-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            if (!confirm('Xác nhận xóa nút liên hệ này?')) return;
            const uuid = this.dataset.uuid;
            const card = this.closest('.contact-channel-item');
            fetch(`{{ url('admin/contact-channel/destroy') }}/${uuid}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            }).then(res => res.json()).then(data => {
                if (data.success && card) {
                    card.remove();
                }
            });
        });
    });
});
</script>
@endpush
