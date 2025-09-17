<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProdutosResource;
use App\Models\Produto;
use App\Traits\HttpResponses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProdutoController extends Controller
{
use HttpResponses;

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


    public function index()
    {
        return ProdutosResource::collection(Produto::all());
    }

    public function show(Produto $produto)
    {
        return new ProdutosResource($produto);
    }


    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3|max:255',
            'description' => 'required|min:3',
            'amount' => 'required|numeric:3.20',
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:1024',
            'categoria_id' => 'required|exists:categorias,id',
            'marca_id' => 'required|exists:marcas,id',
            'status' => 'required|in:1,0',

        ]);


        if($validator->fails()){
            return $this->error('Data Invalid', 422, $validator->errors());
        }

        $created = Produto::create($validator->validate());

        if($created){
            return $this->response('Produto Created', 200, new ProdutosResource(
                $created
            ));
        }
        return $this->response('Produto Not Created', 400);

    }


    public function update(Request $request, Produto $produto)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3|max:255',
            'description' => 'required|min:3',
            'amount' => 'required|numeric:3.20',
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:1024',
            'categoria_id' => 'required|exists:categorias,id',
            'marca_id' => 'required|exists:marcas,id',
            'status' => 'required|in:1,0',

        ]);

        if($validator->fails()){
            return $this->error('Data Invalid', 422, $validator->errors());
        }

        $validated = $validator->validated();

        $updated = $produto->update([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'amount' => $validated['amount'],
            'photo' => $validated['photo'],
            'categoria_id' => $validated['categoria_id'],
            'marca_id' => $validated['marca_id'],
            'status' => $validated['status'],
        ]);

        if($updated){
            return $this->response('Produto Updated', 200, new ProdutosResource($produto));
        }

        return $this->error('Produto not updated', 400);

    }

    public function destroy(Produto $produto)
    {
        $deleted = $produto->delete();

        if($deleted){
            return $this->response('Produto deleted', 200);
        }
        return $this->error('Produto not deleted', 400);

    }
}

