<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Slider;
use App\Repositories\Contracts\SliderRepositoryInterface;

class SliderController extends Controller
{

    private $modelRepository;
    private $perPage = 10;
    private $route = 'slider';
    private $search = ['name','description'];

    public function __construct(SliderRepositoryInterface $modelRepository)
    {
        $this->modelRepository = $modelRepository;
    }

    public function index(SliderRepositoryInterface $modelRepository, Request $request)
    {
        $routeName = $this->route;
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route($routeName . '.index'), 'titulo'=>'Slider'],
        ];

        $columnList = ['id' => 'ID', 'title' => 'Título', 'description' => 'Descrição', 'created_at' => 'Criado em', 'updated_at' => 'Atualizado em'];
        $pageTitle = 'Todos de Slider';
        $criar = 'Adicionar Slider';

        $search = $request->input('search', '');

        if ($search) {
            $data = $this->modelRepository->findWhereLike($this->search, $search, 'id', 'DESC');
        } else {
            $data = $this->modelRepository->paginate(perPage: $this->perPage, column: 'id', order: 'DESC');
        }

        return view('admin.' . $routeName . '.index', [
            'data' => $data,
            'caminhos' => $caminhos,
            'routeName' => $routeName,
            'columnList' => $columnList,
            'pageTitle' => $pageTitle,
            'criar' => $criar,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $routeName = $this->route;
        $pageTitle = 'Criar Slider';
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route($routeName . '.index'), 'titulo'=>'Slider'],
            ['url'=>route($routeName . '.create'), 'titulo'=>'Criar'],
        ];

        return view('admin.' . $routeName . '.create', compact('caminhos','routeName', 'pageTitle'));
    }

    /** 
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $routeName = $this->route;

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'url' => 'nullable|string|max:255|alpha_dash',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            if ($request->hasFile('image')) {
                $validated['image'] = $request->file('image')->store('slider', 'public');
            }

            // Monta a URL completa a partir do slug digitado
            if (!empty($validated['url'])) {
                $validated['url'] = url('/' . \Illuminate\Support\Str::slug($validated['url']));
            }

            $this->modelRepository->create($validated);

            Toast::success('Slider criado com sucesso!');
            return redirect()->route($routeName . '.index');
        } catch (\Exception $e) {
            Log::error('Erro ao criar slider: ' . $e->getMessage());
            Toast::error('Ocorreu um erro ao criar o slider.');
            return redirect()->back()->withInput();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $routeName = $this->route;
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route($routeName . '.index'), 'titulo'=>'Slider'],
            ['url'=>route($routeName . '.show', $id),    'titulo'=>'Show'],
        ];

        if (!$slider = Slider::find($id))
            return redirect()->route($routeName . '.index');
        

        return view('admin.' . $routeName . '.show', [
            'slider' => $slider,
            'caminhos' => $caminhos
        ])->with(['message' => 'Show atualizado com sucesso!']);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $routeName = $this->route;
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route($routeName . '.index'), 'titulo'=>'Slider'],
            ['url'=>route($routeName . '.edit', $id), 'titulo'=>'Editar'],
        ];

        if (!$slider = Slider::find($id))
            return redirect()->route($routeName . '.index');
        
        return view('admin.' . $routeName . '.edit', [
            'slider' => $slider,
            'caminhos' => $caminhos,
            'routeName' => $routeName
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
        $routeName = $this->route;
        $slider = Slider::find($id);

        if(!empty($request->file('image'))){
            Storage::delete($slider->image);
            Cropper::flush($slider->image);
            $slider->image = '';
        }

        $slider->update($request->all());

        if(!empty($request->file('image'))){
            $slider->image = $request->file('image')->store('slider');
        }

        Toast::success('Slider atualizado com sucesso!');
        return redirect()->route($routeName . '.edit', $slider->id);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $routeName = $this->route;
        if (!$slider = Slider::find($id))
            return redirect()->route($routeName . '.index');

        $slider->delete();

        return redirect()->route($routeName . '.index')->with(['message' => 'Apagar atualizado com sucesso!']);
    }
}
