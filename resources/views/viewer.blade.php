<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Article Viewer</title>

    <style>
        body {
            font-family: Arial;
            max-width: 900px;
            margin: 40px auto;
            background: #f5f5f5;
        }

        .content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            line-height: 1.8;
        }

        a {
            display: inline-block;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <h2>Saved Article</h2>

    <div class="content">
        {!! $article->content !!}
    </div>

    <a href="/">Create New Article</a>

</body>
</html>