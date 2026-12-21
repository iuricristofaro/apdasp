<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Support\Cropper;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('blog.index'), 'titulo'=>'Blog'],
        ];

        $blogs = Blog::orderBy('id','DESC')->paginate(5);

        return view('admin.blog.index', [
            'blogs' => $blogs,
            'caminhos' => $caminhos
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('blog.index'), 'titulo'=>'Blog'],
            ['url'=>'Criar', 'titulo'=>'Criar'],
        ];

        return view('admin.blog.create', compact('caminhos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $blog = Blog::create($request->all());


        if(!empty($request->file('cover'))){
            $blog->cover = $request->file('cover')->store('blog');
            $blog->save();
        }

        return redirect()->route('blog.create', compact('blog'))->with(['message' => 'Novo cadastrado com sucesso!']);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('blog.index'), 'titulo'=>'blog'],
            ['url'=>'Show', 'titulo'=>'Show'],
        ];

        if (!$blog = Blog::find($id))
            return redirect()->route('blog.index');
        

        return view('admin.blog.show', [
            'blog' => $blog,
            'caminhos' => $caminhos ])->with(['message' => 'Show atualizado com sucesso!']);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('blog.index'), 'titulo'=>'Blog'],
            ['url'=>'edit', 'titulo'=>'Editar'],
        ];

        if (!$blog = Blog::find($id))
            return redirect()->route('blog.index');
        
        return view('admin.blog.edit', [
            'blog' => $blog,
            'caminhos' => $caminhos,
        ]);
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
        $blog = Blog::find($id);

     
        if(!empty($request->file('cover'))){
            Storage::delete($blog->cover);
            Cropper::flush($blog->cover);
            $blog->cover = '';
        }

        $blog->update($request->all());

        if(!empty($request->file('cover'))){
            $blog->cover = $request->file('cover')->store('blog');
        }

        

        return redirect()->route('blog.edit', compact('blog'))->with(['message' => 'Blog atualizado com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$blog = Blog::find($id))
            return redirect()->route('blog.index');

        $blog->delete();

        return redirect()->route('blog.index');
    }
}
