<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SubCategoriaResource;
use App\Models\SubCategoria;
use App\Traits\HttpResponses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SubCategoriaController extends Controller
{
    use HttpResponses;

    public $name = '';
    public $status = '';
    public $subcategoriaId;
    public $categoria_id = '';


    public function index()
    {
    return SubCategoriaResource::collection(
        SubCategoria::with('categoria')->get()
    );
    }

    public function show(SubCategoria $subcategoria)
{
    return new SubCategoriaResource(
        $subcategoria->load('categoria')
    );
}


    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3|max:255',
            'status' => 'required|in:1,0',
            'categoria_id' => 'required|exists:categorias,id',

        ]);


        if($validator->fails()){
            return $this->error('Data Invalid', 422, $validator->errors());
        }

        $created = SubCategoria::create($validator->validate());

        if($created){
            return $this->response('SubCategoria Created', 200, new SubCategoriaResource(
                $created
            ));
        }
        return $this->response('SubCategoria Not Created', 400);

    }


    public function update(Request $request, SubCategoria $subcategoria)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3|max:255',
            'status' => 'required|in:1,0',
            'categoria_id' => 'required|exists:categorias,id',
        ]);

        if($validator->fails()){
            return $this->error('Data Invalid', 422, $validator->errors());
        }

        $validated = $validator->validated();

        $updated = $subcategoria->update([
            'name' => $validated['name'],
            'status' => $validated['status'],
            'categoria_id' => $validated['categoria_id'],
        ]);

        if($updated){
            return $this->response('SubCategoria Updated', 200, new SubCategoriaResource($subcategoria));
        }

        return $this->error('SubCategoria not updated', 400);

    }

    public function destroy(SubCategoria $subcategoria)
    {
        $deleted = $subcategoria->delete();

        if($deleted){
            return $this->response('SubCategoria deleted', 200);
        }
        return $this->error('SubCategoria not deleted', 400);

    }
}

