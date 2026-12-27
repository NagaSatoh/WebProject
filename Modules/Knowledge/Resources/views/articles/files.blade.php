<div class="sources" id="vault" data-url="{{ route('modules.documents.sources.store') }}">
    <strong>Tệp riêng · Documents</strong>
    @if (!empty($problem))
        <p class="error">{{ $problem }}</p>
    @else
        <div id="versions">
            @foreach ($documents ?? [] as $file)
                <label class="check" data-document="{{ $file->document_id }}">
                    <input type="checkbox" name="files[]" value="{{ $file->id }}" @checked(in_array($file->id, $selected))>
                    <span>{{ $file->filename }} · v{{ $file->revision }}</span>
                </label>
            @endforeach
        </div>
        <label for="target">Lưu tệp vào</label>
        <select id="target">
            <option value="">Tài liệu mới</option>
            @foreach ($documents ?? [] as $file)
                @if ($file->revision == $file->latest)
                    <option value="{{ $file->document_id }}" data-base="{{ $file->latest }}">#{{ $file->document_id }} · {{ $file->filename }} (v{{ $file->latest }})</option>
                @endif
            @endforeach
        </select>
        <input id="file" type="file" aria-label="Chọn tệp riêng" accept=".md,.txt,.pdf,.png,.jpg,.jpeg">
        <small>TXT, MD, PDF, PNG, JPEG · Tối đa 1 MiB. Tệp được lưu riêng khi tải lên.</small>
        <div><button class="light" type="button" id="upload">Tải lên và gắn</button></div>
        <details id="revoke-panel" hidden>
            <summary>Thu hồi cả tài liệu đã chọn</summary>
            <p>Tất cả phiên bản sẽ ngừng truy cập trên mọi bài viết.</p>
            <input id="why" maxlength="200" aria-label="Lý do thu hồi" placeholder="Lý do thu hồi">
            <button type="button" id="revoke" class="danger">Xác nhận thu hồi</button>
        </details>
        <div id="feedback" role="status"></div>
    @endif
    @foreach (array_diff($selected, array_keys($documents ?? [])) as $missing)
        <label class="check warn"><input type="checkbox" name="files[]" value="{{ $missing }}" checked>
            Nguồn không khả dụng. Bỏ chọn để gỡ khỏi phiên bản mới.</label>
    @endforeach
</div>
