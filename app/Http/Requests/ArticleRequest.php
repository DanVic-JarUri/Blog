<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArticleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        /*
        Al actualizar un registro, laravel simpre va a revisar que el slug sea único, por lo que al tratar de 
        cambiar cualquier campo de un registro, es posible que no lo permita a no ser que cambies su propio slug,
        ya que detecta en la base de datos el slug del regsitro actual y al ver que es el mismo, dara error y no
        permitira el cambio. Para evitar esto, hay que indicarle a laravel que al momento de revisar los regsitros
        ignore el slug del id del registro que se quiere actualizar, permitiendo conservar el slug (a no ser que se
        quiera cambiar), realizar la actualización de los datos

                unique:tabla,columna,valor_a_ignorar

        Al crear un nuevo registro, el slug es obligatorio y debe ser unico en la tabla articles
        */
        $slug = request()->isMethod('put') ? 'required|unique:articles,slug,' . $this->id : 'required|unique:articles';
        
        /*
        Si el metodo es put, permite que no se actualice la imagen. Esto no significa que la imagen actual se vaya
        a conservar o a eliminar, simplemente seiginifica que no va dar error por no proporcionar una imagen en el
        formulario al actualizar un registro.
        Si el metodo es create, incluir una imagen es obligatorio y debe ser imagen
        */
        $image = request()->isMethod('put') ? 'nullable|mimes:jpeg,jpg,png,gif,svg|max:8000' : 'required|image';
        return [
            'title' => 'required|min:5|max:255',
            'slug' => $slug,
            'introduction' => 'required|min:10|max:255',
            'body' => 'required',
            'image' => $image,
            'status' => 'required|boolean',
            'category_id' => 'required|integer'
        ];
    }
}
