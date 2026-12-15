<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index()
    {
        //Mostar categorías en la vista del admin
        $categories = Category::orderBy('id', 'desc')->simplePaginate(8);

        return view('admin.categories.index', compact('categories'));
    }

    
    public function create()
    {
        //Redirigir a la vista
        return view('admin.categories.create');
    }

    
    public function store(CategoryRequest $request)
    {
        //Pasar los datos de la solicitud a $category
        $category = $request->all();

        //Validar si hay archivo
        if($request->hasFile('image')){
            $category['image'] = $request->file('image')->store('categories');
        }

        //Guardar información
        Category::create($category);

        return redirect()->action([CategoryController::class, 'index'])
                            ->with('success-create', 'Categoría creada con éxito');

    }

    
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    
    public function update(CategoryRequest $request, Category $category)
    {
        //Si usuario sube una imagen
        if($request->hasFile('image')){
            
            //Eliminar imagen con storage
            Storage::disk('public')->delete($category->image);

            //Asignar nueva imagen
            $category['image'] = $request->file('image')->store('categories');
        }

        //Actualizar los otros datos
        $category->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'status' => $request->status,
            'is_featured' => $request->is_featured
        ]);

        return redirect()->action([CategoryController::class, 'index'])
                            ->with('success-update', 'Categoría actualizada con éxito');
    }

    
    public function destroy(Category $category)
    {
        //Eliminar imagen de la categoría
        //hasFile es un metodo de request, que es el encargado de traer los datos del formulario.
        //Como aqui no se esta usando request, solo hay que comprobar si existe una ruta en el campo image
        if($category->image){
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return redirect()->action([CategoryController::class, 'index'])
                            ->with('success-delete', 'Categoría eliminada con éxito');
    }

    public function detail(Category $category){
        
        $this->authorize('published', $category);

        $articles = Article::where([
            ['category_id', $category->id],
            ['status', '1']
        ])->orderBy('id', 'desc')->simplePaginate(5);

        $navbar = Category::where([
            ['status', 1],
            ['is_featured', 1]
        ])->paginate(3);

        return view('subscriber.categories.detail', compact('articles', 'category', 'navbar'));
    }
}
