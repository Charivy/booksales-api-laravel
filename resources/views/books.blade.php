<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku - Book Sales API</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        table { width: 50%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f4f4f4; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>

    <h1>Daftar Buku</h1>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
                <tr>
                    <td>{{ $book['name'] }}</td>
                    <td>{{ $book['description'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br>
    <a href="/genres">Lihat Daftar Genre</a>
    <br>
    <a href="/authors">Lihat Daftar Author</a>

</body>
</html>