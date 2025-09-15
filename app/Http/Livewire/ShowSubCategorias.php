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
    public $subcategoriaId;
    public $categoria_id = '';

    protected $rules = [
        'name' => 'required|min:3|max:255',
        'status' => 'required|in:1,0',
        'categoria_id' => 'required|exists:categorias,id',
    ];

    protected $messages = [
        'status.required' => 'Selecione um status antes de continuar.',
        'status.in' => 'Selecione uma opção válida.',
        'categoria_id.required' => 'Selecione uma categoria antes de continuar.',
        'categoria_id.exists' => 'Categoria selecionada é inválida.',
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
