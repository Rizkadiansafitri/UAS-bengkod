<div class="flex gap-2 ml-auto mr-2">
    <a class="btn btn-success btn-sm" href="{{ route('export', [$type, 'excel']) }}">Excel</a>
    <a class="btn btn-error btn-sm" href="{{ route('export', [$type, 'pdf']) }}">PDF</a>
</div>
