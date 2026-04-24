<table border="1">
<tr><th>Lokasi</th><th>Status</th><th>Feedback</th></tr>
@foreach($data as $d)
<tr>
<td>{{$d->lokasi}}</td>
<td>{{$d->status}}</td>
<td>{{$d->feedback}}</td>
</tr>
@endforeach
</table>
