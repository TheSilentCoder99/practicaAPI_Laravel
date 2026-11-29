<?php

namespace App\Http\Controllers;

use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Models\Course;
use App\Models\Academy;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Academy $academy)
    {
        // A través del model binding primero encuentro la academia (a través de una ruta anidada). Con el objeto "padre" o sea, academia, obtengo los cursos que contiene directamente. Así no hace falta estar haciendo consultas.
        $cursos = $academy->courses()->get();

        return response()->json([
        'message' => 'Todos los cursos',
        'datos' => $cursos
    ], 200);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCourseRequest $request, Academy $academy)
    {
        $NuevoCurso = $request->validated();

        $course = $academy->courses()->create($NuevoCurso);

        return response()->json([
            'message' => 'Curso creado correctamente.',
            'datos' => $course,
        ], 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(Academy $academy, Course $course)
    {

        return response()->json([
        'message' => 'Datos del curso',
        'datos' => $course
    ], 200);


    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCourseRequest $request, Academy $academy, Course $course)
    {
        
        $actualizacion = $request->validated();

        $course->update($actualizacion);

        return response()->json([
        'message' => 'Curso actualizado correctamente.',
        'datos' => $course
        ], 200);

    }

    /**
     * Remove the specified resource from storage.
     */

    // En rutas anidadas con {academy} y {course}, la firma del método debe declarar ambos parámetros en el orden que aparecen en la ruta:
    public function destroy(Academy $academy, Course $course){

        $course->delete();

        return response()->json([
        'message' => 'Curso eliminado correctamente.',
        'datos' => $course
        ], 200);
    }

    public function students(Academy $academy, Course $course){

        $estudiantes = $course->students()->get();

          return response()->json([
        'message' => 'Estudiantes del curso',
        'datos' => $estudiantes
        ], 200);

    }

    // Implementa varios endpoints no-REST (no estándar) que permitan, mediante peticiones POST/DELETE, enrolar y desenrolar estudiantes en un curso. Estas rutas deben ser autenticadas (con token) y autorizadas (solo los propietarios de la academia donde se imparte ese curso deben poder hacerlo). Las rutas pueden ser algo como: /api/courses/{course}/enroll/{student} o /api/courses/{course}/unenroll/{student}.


    public function enroll(Academy $academy, Course $course, string $id){

        $estudiante = $course->students()->findOrFail($id);

        if($estudiante){
            $course->students()->detach($id);

            return response()->json([
            'message' => 'Estudiante apuntado correctamente',
            'datos' => $estudiante
            ], 200);
        }

        return response()->json([
            'message' => 'Este estudiante no está apuntado a este curso',
            'datos' => $estudiante
            ], 400);
    
        

    }

     public function unenroll(Academy $academy, Course $course, string $id){

        

          return response()->json([
        'message' => 'Estudiante desapuntado correctamente',
        'datos' => $estudiante
        ], 200);

    }



}
