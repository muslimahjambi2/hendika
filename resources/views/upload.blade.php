<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload File dengan Preview - Laravel 10</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

    <div class="max-w-md mx-auto bg-white rounded-xl shadow-md p-6">
        <h2 class="text-2xl font-bold mb-4 text-center">Upload File</h2>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>

            @if (session('path'))
                <p class="text-sm text-gray-500">File disimpan di: <code>/storage/{{ session('path') }}</code></p>
                @if (Str::endsWith(session('path'), ['.jpg', '.jpeg', '.png', '.gif']))
                    <img src="{{ asset('storage/' . session('path')) }}" class="mt-3 w-full rounded">
                @else
                    <embed src="{{ asset('storage/' . session('path')) }}" type="application/pdf" width="100%" height="400px" class="mt-3">
                @endif
            @endif
        @endif

        <form action="/upload" method="POST" enctype="multipart/form-data" class="mt-4">
            @csrf

            <label for="file" class="block mb-2 font-semibold">Pilih Gambar atau PDF:</label>
            <input type="file" id="file" name="file" accept="image/*,.pdf"
                   class="border rounded w-full p-2 mb-4" required>

            @error('file')
                <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
            @enderror

            <div id="preview" class="mb-4"></div>

            <button type="submit"
                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded w-full">
                Upload
            </button>
        </form>
    </div>

    <script>
        const fileInput = document.getElementById('file');
        const preview = document.getElementById('preview');

        fileInput.addEventListener('change', () => {
            preview.innerHTML = '';
            const file = fileInput.files[0];

            if (!file) return;

            if (file.type.startsWith('image/')) {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.className = 'mt-2 w-full rounded';
                preview.appendChild(img);
            } else if (file.type === 'application/pdf') {
                const embed = document.createElement('embed');
                embed.src = URL.createObjectURL(file);
                embed.type = 'application/pdf';
                embed.width = '100%';
                embed.height = '400px';
                embed.className = 'mt-2 rounded';
                preview.appendChild(embed);
            } else {
                preview.innerHTML = '<p class="text-red-500 text-sm mt-2">File tidak didukung</p>';
            }
        });
    </script>
</body>
</html>
