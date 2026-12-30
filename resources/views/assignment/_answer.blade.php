{{-- Menampilkan isi jawaban. Variabel: $submission --}}
@if ($submission->text_answer)
    <div class="mb-3">
        <div class="text-secondary small mb-1">Jawaban teks</div>
        <div class="p-3 bg-body-tertiary rounded" style="white-space: pre-line">{{ $submission->text_answer }}</div>
    </div>
@endif
@if ($submission->link_url)
    <div class="mb-3">
        <div class="text-secondary small mb-1">Link</div>
        <a href="{{ $submission->link_url }}" target="_blank" rel="noopener">{{ $submission->link_url }}</a>
    </div>
@endif
@if ($submission->file_path)
    <div class="mb-3">
        <div class="text-secondary small mb-1">Berkas</div>
        <a href="{{ route('submissions.download', $submission) }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-download me-1"></i> {{ $submission->file_name }}
        </a>
    </div>
@endif
