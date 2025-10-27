<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? $app_name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        .alert {
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
        }

        .alert-success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }

        .post {
            margin: 20px 0;
            padding: 15px;
            border: 1px solid #ddd;
        }
    </style>
</head>

<body>
    <header>
        <h1>{{ $app_name }} <small>v{{ $version }}</small></h1>
    </header>

    <main>
        @if($user->isActive)
        <div class="alert alert-success">
            Welcome back, {{ $user->name }}!
        </div>
        @endif

        <h2>{{ $title }}</h2>

        <p>Hello {{ $user->name }} ({{ $user->email }})!</p>

        <h3>Recent Posts</h3>
        @forelse($posts as $post)
        <article class="post">
            <h4>{{ $post->title }}</h4>
            <p>{{ $post->content }}</p>
        </article>
        @empty
        <p>No posts available.</p>
        @endforelse
    </main>

    <footer>
        <p>Powered by AnTemplate {{ $version }}</p>
    </footer>
</body>

</html>