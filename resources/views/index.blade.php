<x-layout>
    <div>index page</div>

    @if(count($kategoris) > 0 )
        @foreach($kategoris as $kategori)
            <div>{{$kategori->nama}}</div>
        @endforeach

    @else
        <div>No kategoris</div>
    @endif

</x-layout>