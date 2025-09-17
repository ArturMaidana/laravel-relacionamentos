<?php

namespace App\Http\Livewire;

use App\Models\SubCategoria;
use App\Models\Categoria;
use Livewire\Component;
use Livewire\WithPagination;

class ShowSubCategorias extends Component
{
    use WithPagination;

    public $name = '';
    public $status = '';
    public $subcategoriaId = null;
    public $categoria_id = [];

    protected $rules = [
        'categoria_id' => 'required|exists:categorias,id',
        'name' => 'required|min:3|max:280',
        'status' => 'required|in:1,0',
    ];

    protected $messages = [
        'categoria_id.required' => 'A categoria é obrigatória.',
        'name.required' => 'O nome da subcategoria é obrigatório.',
        'name.min' => 'O nome deve ter pelo menos 3 caracteres.',
        'name.max' => 'O nome não pode ter mais de 280 caracteres.',
        'status.required' => 'O status é obrigatório.',
        'status.in' => 'Status inválido.',
    ];


    public function render()
    {
        $subcategorias = SubCategoria::with('categoria')->latest()->paginate(10);
        $categorias = Categoria::where('status', 1)->orderBy('name')->get();

        return view('livewire.show-sub_categorias', [
            'subcategorias' => $subcategorias,
            'categorias' => $categorias
        ]);
    }

    public function create()
    {
        $this->validate();

        SubCategoria::create([
            'name' => $this->name,
            'status' => $this->status,
            'categoria_id' => $this->categoria_id,
        ]);

        $this->reset(['name', 'status', 'categoria_id']);
    }

    public function edit($id)
    {
        $subcategoria = SubCategoria::findOrFail($id);

        $this->subcategoriaId = $subcategoria->id;
        $this->name = $subcategoria->name;
        $this->status = $subcategoria->status;
        $this->categoria_id = $subcategoria->categoria_id;
    }

    public function update()
    {
        $this->validate();

        $subcategoria = SubCategoria::findOrFail($this->subcategoriaId);

        $subcategoria->update([
            'name' => $this->name,
            'status' => $this->status,
            'categoria_id' => $this->categoria_id,
        ]);

        $this->reset(['subcategoriaId', 'name', 'status', 'categoria_id']);
    }

    public function delete(SubCategoria $subcategoria)
    {
        $subcategoria->delete();
    }
}
