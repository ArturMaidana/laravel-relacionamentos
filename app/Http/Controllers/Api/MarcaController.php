<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MarcaResource;
use App\Models\Marca;
use App\Traits\HttpResponses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class MarcaController extends Controller
{
    use HttpResponses;

    public $name = '';
    public $status = '';
    public $marcaId;
    public $marca = '';

    protected $rules = [
        'name' => 'required|min:3|max:255',
        'status' => 'required|in:1,0',
    ];

    public function index()
    {
    //   $marcas = Marca::latest()->paginate(10);
    //   return $this->response('Marcas fetched successfully', 200, $marcas->toArray());
        return MarcaResource::collection(Marca::all());
    }

    public function show(Marca $marca)
    {
        return new MarcaResource($marca);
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

        $created = Marca::create($validator->validate());

        if($created){
            return $this->response('Marca Created', 200, new MarcaResource(
                $created
            ));
        }
        return $this->response('Marca Not Created', 400);

    }


    public function update(Request $request, Marca $marca)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3|max:255',
            'status' => 'required|in:1,0',
        ]);

        if($validator->fails()){
            return $this->error('Data Invalid', 422, $validator->errors());
        }

        $validated = $validator->validated();

        $updated = $marca->update([
            'name' => $validated['name'],
            'status' => $validated['status']
        ]);

        if($updated){
            return $this->response('Marca Updated', 200, new MarcaResource($marca));
        }

        return $this->error('Marca not updated', 400);

    }

    public function destroy(Marca $marca)
    {
        $deleted = $marca->delete();

        if($deleted){
            return $this->response('Marca deleted', 200);
        }
        return $this->error('Marca not deleted', 400);

    }
}
