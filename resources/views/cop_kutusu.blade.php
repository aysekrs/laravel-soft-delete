<h3>Çöp Kutusu</h3>
@if(session('mesaj')) <div style="color:green">{{ session('mesaj') }}</div> @endif

<table border="1">
    <tr>
        <th>Ürün Adı</th>
        <th>İşlem</th>
    </tr>
    @foreach($silinenler as $urun)
    <tr>
        <td>{{ $urun->ad }}</td>
        <td> <a href="{{ route('geri.yukle', $urun->id) }}">Geri Yükle</a> </td>
    </tr>
    @endforeach
</table>