<h3>Data Dosen</h3>

@foreach ($data as $dosen)
    <p>Nama: {{ $dosen['nama'] }}</p>
    <p>NIP: {{ $dosen['nip'] }}</p>
    <hr>
@endforeach
