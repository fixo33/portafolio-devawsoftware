<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Portfolio;
use App\Models\Skill;
use Illuminate\Http\Request;

/**
 * Controlador para gestionar las operaciones CRUD de portfolios.
 *
 * Este controlador maneja la creación, lectura, actualización y eliminación
 * de portfolios, incluyendo el manejo de imágenes y relaciones con categorías
 * y habilidades.
 *
 * @author Fabian Silva <fabian.silva@consulti.ec>
 * @version 1.0
 */
class PortfolioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $portfolios = Portfolio::all()->where('user_id', auth()->user()->id);
        $categories = Category::all();
        $skills = Skill::all();

        foreach ($portfolios as $key => $value) {
            $portfolios[$key]['skills'] = Portfolio::find($value->id)->skills->pluck('id')->toArray();
        }

        return response()->json([
            'message' => 'Successfully retrieved portfolio!',
            'portfolios' => $portfolios,
            'categories' => $categories,
            'skills' => $skills,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    /**
     * Almacena un nuevo portfolio en la base de datos.
     *
     * Este método crea un nuevo portfolio con los datos proporcionados,
     * incluyendo título, descripción, enlaces, repositorio GitHub,
     * imagen y relaciones con categorías y habilidades.
     *
     * @author Fabian Silva <fabian.silva@consulti.ec>
     * @version 1.0
     *
     * @param Request $request Objeto Request con los datos del portfolio
     * @return \Illuminate\Http\JsonResponse Respuesta JSON con el portfolio creado
     */
    public function store(Request $request)
    {
        // Validar los datos de entrada
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'link' => 'nullable|url',
            'github_repo' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'target' => 'required|in:_blank,_self',
            'category_id' => 'required|exists:categories,id',
            'skills' => 'nullable|string',
        ]);

        $portfolio = new Portfolio($request->all());
        $portfolio->user_id = auth()->user()->id;

        if (!$request->category_id) {
            $portfolio->category_id = 1;
        }

        if ($request->file('image')) {
            try {
                $file = $request->file('image');
                $name = 'mp_'.time().'.'.$file->getClientOriginalExtension();
                $path = public_path().'/images/portfolio/';
                
                // Verificar que el directorio existe y es escribible
                if (!is_dir($path)) {
                    mkdir($path, 0755, true);
                }
                
                if (!is_writable($path)) {
                    throw new \Exception('El directorio de imágenes no es escribible');
                }
                
                $file->move($path, $name);
                $portfolio->image = $name;
            } catch (\Exception $e) {
                \Log::error('Error al subir imagen: ' . $e->getMessage());
                return response()->json([
                    'message' => 'Error al subir la imagen: ' . $e->getMessage()
                ], 500);
            }
        }

        $portfolio->save();
        
        // Procesar skills: convertir string a array si es necesario
        if ($request->skills) {
            $skills = is_array($request->skills) ? $request->skills : explode(",", $request->skills);
            $portfolio->skills()->sync($skills);
        }

        return response()->json([
            'message' => 'Skill created successfully!',
            'portfolio' => $portfolio,
        ], 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Portfolio  $portfolio
     * @return \Illuminate\Http\Response
     */
    public function show(Portfolio $portfolio)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Portfolio  $portfolio
     * @return \Illuminate\Http\Response
     */
    public function edit(Portfolio $portfolio)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Portfolio  $portfolio
     * @return \Illuminate\Http\Response
     */
    /**
     * Actualiza un portfolio existente en la base de datos.
     *
     * Este método actualiza un portfolio con los datos proporcionados,
     * incluyendo título, descripción, enlaces, repositorio GitHub,
     * imagen y relaciones con categorías y habilidades.
     *
     * @author Fabian Silva <fabian.silva@consulti.ec>
     * @version 1.0
     *
     * @param Request $request Objeto Request con los datos actualizados del portfolio
     * @param Portfolio $portfolio Objeto Portfolio a actualizar
     * @return \Illuminate\Http\JsonResponse Respuesta JSON con el portfolio actualizado
     */
    public function update(Request $request, Portfolio $portfolio)
    {
        // Validar los datos de entrada
        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'link' => 'nullable|url',
            'github_repo' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'target' => 'sometimes|required|in:_blank,_self',
            'category_id' => 'sometimes|required|exists:categories,id',
            'skills' => 'nullable|string',
        ]);

        $portfolio = Portfolio::find($portfolio->id);
        $portfolio->preventAttrSet = true;
        $full_path = public_path('images/portfolio/').$portfolio->image;

        $portfolio->update($request->all());
        
        // Procesar skills: convertir string a array si es necesario
        if ($request->skills) {
            $skills = is_array($request->skills) ? $request->skills : explode(",", $request->skills);
            $portfolio->skills()->sync($skills);
        }

        if ($request->file('image')) {
            try {
                if(file_exists($full_path) && $portfolio->image) {
                    unlink($full_path);
                }

                $file = $request->file('image');
                $name = 'mp_'.time().'.'.$file->getClientOriginalExtension();
                $path = public_path().'/images/portfolio/';
                
                // Verificar que el directorio existe y es escribible
                if (!is_dir($path)) {
                    mkdir($path, 0755, true);
                }
                
                if (!is_writable($path)) {
                    throw new \Exception('El directorio de imágenes no es escribible');
                }
                
                $file->move($path, $name);
                $portfolio->image = $name;
                $portfolio->save();
            } catch (\Exception $e) {
                \Log::error('Error al subir imagen: ' . $e->getMessage());
                return response()->json([
                    'message' => 'Error al subir la imagen: ' . $e->getMessage()
                ], 500);
            }
        }

        return response()->json([
            'message' => 'Portfolio updated successfully!',
            'portfolio' => $portfolio,
            'request' => $request
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Portfolio  $portfolio
     * @return \Illuminate\Http\Response
     */
    public function destroy(Portfolio $portfolio)
    {
        $full_path = public_path('images/portfolio/').$portfolio->image;

        if (file_exists($full_path) && $portfolio->image) {
            unlink($full_path);
        }
        $portfolio->delete();
    }
}
