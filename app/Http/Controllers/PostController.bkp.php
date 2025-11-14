<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function create(Request $request)
    {
        $new_post = [
            'title' => 'Meu primeiro post',
            'content' => 'Cunteúdo qualquer',
            'author' => 'Renan'
        ];

        // Forma mais convencional
        $post = new Post($new_post);
        $post->save();

        $post = new Post();
        $post->title = "Novo";
        $post->content = "Novo 2";
        $post->author = "Novo 3";
        $post->save();


        dd($post);
    }

    public function read(Request $request)
    {
        $post = new Post();
        $post = $post->find(1);
        //$posts = $post->where('id', 1)->get();

        dd($post);
    }

    public function readAll(Request $request)
    {
        //$post = new Post();
        //$posts = $post->all();

        $posts = Post::all();

        return $posts;
    }

    public function update(Request $request)
    {
        $post = Post::find(1);

        $post->title = 'Meu post atualizado';
        $post->save();

        $posts = Post::where('id', '>', 0)->update([
            'author' => 'desconhecido',
            'title' => 'alterado'
        ]);

        return $posts;
    }

    public function delete(Request $request)
    {
        $post = Post::find(1);

        if ($post)
            return $post->delete();

        return 'Não existe post com esse id';
    }

    public function deleteAll(Request $request)
    {
        return Post::where('id', '>', 0)->delete();
    }
}
