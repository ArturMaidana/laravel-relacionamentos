<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoriaResource;
use App\Models\Categoria;
use App\Traits\HttpResponses;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
   use HttpResponses;

    public $name = '';
    public $status = '';
    public $categoriaId;

    public function index()
    {

        return CategoriaResource::collection(Categoria::all());
    }

    public function show(Categoria $categoria)
    {
        return new CategoriaResource($categoria);
    }


    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3|max:255',
            'status' => 'required|in:1,0',
        ]);


        if($validator->fails()){
            return $this->error('Data Invalid', 422, $validator->errors());
        }

        $created = Categoria::create($validator->validate());

        if($created){
            return $this->response('Categoria Created', 200, new CategoriaResource(
                $created
            ));
        }
        return $this->response('Categoria Not Created', 400);

    }


    public function update(Request $request, Categoria $categoria)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3|max:255',
            'status' => 'required|in:1,0',
        ]);

        if($validator->fails()){
            return $this->error('Data Invalid', 422, $validator->errors());
        }

        $validated = $validator->validated();

        $updated = $categoria->update([
            'name' => $validated['name'],
            'status' => $validated['status']
        ]);

        if($updated){
            return $this->response('Categoria Updated', 200, new CategoriaResource($categoria));
        }

        return $this->error('Categoria not updated', 400);

    }

    public function destroy(Categoria $categoria)
    {
        $deleted = $categoria->delete();

        if($deleted){
            return $this->response('Categoria deleted', 200);
        }
        return $this->error('Categoria not deleted', 400);

    }
}

