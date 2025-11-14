<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Post::all();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // ganbiarra pq é pra retornar um formulario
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

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $post = new Post();
        $post = $post->find($id);
        //$posts = $post->where('id', 1)->get();

        dd($post);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // ganbiarra pq é pra retornar um formulario
        $post = Post::find($id)->update([
            'author' => 'desconhecido',
            'title' => 'alterado'
        ]);

        return $post;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = Post::find($id);

        if ($post)
            return $post->delete();

        return 'Não existe post com esse id';
    }
}
