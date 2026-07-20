<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <h1>
            投稿一覧
        </h1>
    </head>
    <body>
        <table>
            <tr>
                <th>タイトル</th>
                <th>本文</th>
            </tr>
            @foreach ( $posts as $post)
            <tr>
                <td>{{ $post->title }}</td>
                <td>{{ $post->content }}</td>
            </tr>    
            @endforeach
        </table>
    </body>