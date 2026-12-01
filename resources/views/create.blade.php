<x-layout>
    <form method="POST" action="/kategori">
        @csrf
        <label for="kategori">Enter kategori:</label>
        <input type="text" id="kategori" name="nama">

        <button type="submit">Create kategori</button>
    </form>
</x-layout>