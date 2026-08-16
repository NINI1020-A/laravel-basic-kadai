<h1>投稿作成</h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ url('/posts/store') }}" method="POST">
    @csrf

    <div>
        <label>タイトル</label>
        <input type="text" name="title">
    </div>

    <div>
        <label>本文</label>
        <textarea name="content"></textarea>
    </div>

    <button type="submit">投稿する</button>
</form>