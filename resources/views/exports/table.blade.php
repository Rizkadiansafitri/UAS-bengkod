<style>table{width:100%;border-collapse:collapse;font-size:11px}th,td{border:1px solid #000;padding:4px}</style>
<h2>Data {{ ucfirst($type) }}</h2>
<table>
    <tr>@foreach ($headings as $h)<th>{{ $h }}</th>@endforeach</tr>
    @foreach ($rows as $row)
        <tr>@foreach ($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
    @endforeach
</table>
