<?php

namespace App\Http\Livewire;

use App\Models\SubMarca;
use App\Models\Categoria;
use App\Models\Marca;
use Livewire\Component;
use Livewire\WithPagination;

class ShowSubMarcas extends Component
{
    use WithPagination;

    public $name = '';
    public $status = '';
    public $submarcaId;
    public $marca_id = '';

    protected $rules = [
        'name' => 'required|min:3|max:255',
        'status' => 'required|in:1,0',
        'marca_id' => 'required|exists:marcas,id',
    ];

    protected $messages = [
        'status.required' => 'Selecione um status antes de continuar.',
        'status.in' => 'Selecione uma opção válida.',
        'marca_id.required' => 'Selecione uma categoria antes de continuar.',
        'marca_id.exists' => 'Categoria selecionada é inválida.',
    ];

    public function render()
    {
        $submarcas = SubMarca::with('marca')->latest()->paginate(10);
        $marcas = Marca::where('status', 1)->orderBy('name')->get();

        return view('livewire.show-sub_marcas', [
            'submarcas' => $submarcas,
            'marcas' => $marcas
        ]);
    }

    public function create()
    {
        $this->validate();

        SubMarca::create([
            'name' => $this->name,
            'status' => $this->status,
            'marca_id' => $this->marca_id,
        ]);

        $this->reset(['name', 'status', 'marca_id']);
    }

    public function edit($id)
    {
        $submarca = SubMarca::findOrFail($id);

        $this->submarcaId = $submarca->id;
        $this->name = $submarca->name;
        $this->status = $submarca->status;
        $this->marca_id = $submarca->marca_id;
    }

    public function update()
    {
        $this->validate();

        $submarca = SubMarca::findOrFail($this->submarcaId);

        $submarca->update([
            'name' => $this->name,
            'status' => $this->status,
            'marca_id' => $this->marca_id,
        ]);

        $this->reset(['submarcaId', 'name', 'status', 'marca_id']);
    }

    public function delete(SubMarca $submarca)
    {
        $submarca->delete();
    }
}
