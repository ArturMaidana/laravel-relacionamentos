<?php

namespace App\Http\Livewire;

use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Produto;
use App\Models\SubCategoria;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;


class ShowProdutos extends Component
{

    use WithPagination;
    use WithFileUploads;

    public $user_id;
    public $name = '';
    public $status = '';
    public $description = '';
    public $amount = '';
    public $photo;
    public $categoria_id = '';
    public $marca_id = '';

    public $produtoId;
    public $produto_photo;
    public $count = 0;
    public $marcas = [];
    public $categorias = [];

    protected $rules = [
        'name' => 'required|min:3|max:255',
        'description' => 'required|min:3',
        'amount' => 'required|numeric:3.20',
        'photo' => 'required|image|mimes:jpg,jpeg,png|max:1024',
        'categoria_id' => 'required|exists:categorias,id',
        'marca_id' => 'required|exists:marcas,id',
        'status' => 'required|in:1,0',
    ];

    protected $message = [
        'status.required' => 'Selecione um status antes de continuar.',
        'status.in' => 'Selecione uma opção válida.',
        'amount.required' => 'É necessário declarar o valor do produto.',
        'categoria_id.required' => 'Selecione uma categoria',
        'categoria_id.exists' => 'A categoria selecionada é inválida.',
        'marca_id.required' => 'Selecione uma marca',
        'marca_id.exists' => 'A marca selecionada é inválida.'
    ];

    public function render()
        {
            $this->count++;
            $produtos = Produto::with(['marca', 'categoria'])->latest()->paginate(10);


            return view('livewire.show-produtos', [
                'produtos' => $produtos,

            ]);
        }


    public function mount(){
        $this->categorias = Categoria::where('status', 1)->get();
        $this->marcas = Marca::where('status', 1)->get();
    }

    public function create()
    {
        $this->validate();

        $photoPath = $this->photo->store('photos/produtos', 'public');

        Produto::create([
            'user_id' => Auth::id(),
            'name' => $this->name,
            'description' => $this->description,
            'amount' => $this->amount,
            'photo' => $photoPath,
            'marca_id' => $this->marca_id,
            'categoria_id' => $this->categoria_id,
            'status' => $this->status,
        ]);

        $this->reset();
    }

    public function edit($id)
    {
        $produto = Produto::findOrFail($id);

        $this->produtoId = $produto->id;
        $this->name = $produto->name;
        $this->description = $produto->description;
        $this->amount = $produto->amount;
        $this->photo = $produto->photo;
        $this->categoria_id = $produto->categoria_id;
        $this->marca_id = $produto->marca_id;
        $this->status = $produto->status;
    }

    public function update()
    {
        $this->validate();

        $photoPath = $this->photo->store('photos/produtos', 'public');

        $produto = Produto::findOrFail($this->produtoId);

        $produto->update([
            'name' => $this->name,
            'description' => $this->description,
            'amount' => $this->amount,
            'photo' => $photoPath,
            'marca_id' => $this->marca_id,
            'categoria_id' => $this->categoria_id,
            'status' => $this->status,
        ]);

        $this->reset();
    }


    public function delete(Produto $produto)
    {

        $produto->delete();
    }
}
