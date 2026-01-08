@if ($history->file)
    <a href="{{ getFileLink('thumbnail', $history->file, 'files', '500x500') }}" download>
        <i class="las la-download"></i>
    </a>
@endif