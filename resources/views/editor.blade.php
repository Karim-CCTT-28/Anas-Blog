
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Editor</title>

    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css"
          rel="stylesheet">
</head>
<body style="max-width:900px;margin:40px auto;font-family:Arial">

    <h2>Write Something</h2>

    <form action="/save" method="POST" onsubmit="return prepareContent()">
        @csrf

        <div id="editor" style="height:300px">
            <p>Hello Laravel!</p>
            <p>Start writing here...</p>
        </div>

        <input type="hidden" name="content" id="content">

        <br>

        <button type="submit">Save</button>
    </form>

    <h2>Saved Articles</h2>

<ul>
    @forelse ($articles as $article)
        <li>
            <a href="{{ route('viewer', $article->id) }}">
                Article #{{ $article->id }}
                - {{ $article->created_at->format('Y-m-d H:i') }}
            </a>
        </li>
    @empty
        <li>No articles found.</li>
    @endforelse
</ul>

    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

    <script>
        const quill = new Quill('#editor', {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ header: [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    ['link', 'blockquote', 'code-block'],
                    [{ align: [] }],
                    ['clean']
                ]
            }
        });

        function prepareContent() {
            document.getElementById('content').value =
                quill.getSemanticHTML();

            return true;
        }
    </script>

</body>
</html>
