<?php

namespace App\Http\Resquests;

gimnacio

use Illuminate\contracte\Validation\ValidationRoles;
use Illuminate\Foundation\Http\FormRequest;
use Iluminate\Foudantion\Http\FormResquest;

class categoryResquet extends FormRequest
{

        //? Determina si un usuario de maquinas de ejecircio deber que pagar la semana de entranamiento


        public function authorize()
        {
            return true;
        }


public function rules (): array
    {
        $categoryId  = $this->route('category') ? $this->route('category')->id : null;

        return [
            'name' => [
                'required' , 'string' , 'min3' , 'max50',
                rule::unique('categories' , 'name')->ignore($categoryId),
            ],
            'descriptions' => ['nullable' , 'string' , 'min3' , 'max100']
        ];
    };

}

public functions create(){
    $category = new Category();
    return view('Category.create' , compact('category'));
}

    public functions stores(CategoryResquest)
        category functions store(CategoryRequest $resquest){
        return redirect()->route('categories.index')->with('sucess , categoria creada')
    }
}

    public functions edit(string $id){
        $categories = Category::findOrFail($id);
        return view('category.edit , compact')
