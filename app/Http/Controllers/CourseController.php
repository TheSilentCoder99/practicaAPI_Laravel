<?php

namespace App\Http\Controllers;

use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Models\Course;
use App\Models\Academy;
use App\Models\Student;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Academy $academy)
    {

        $this->authorize('viewAny',Course::class);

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

        $this->authorize('create', [Course::class, $academy]);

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

        $this->authorize('view',$course);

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
    
        $this->authorize('update', $course);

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

        $this->authorize('delete',$course);

        $course->delete();

        return response()->json([
        'message' => 'Curso eliminado correctamente.',
        'datos' => $course
        ], 200);
    }

    public function students(Academy $academy, Course $course){

        $this->authorize('view', $course);

        $estudiantes = $course->students()->get();

        return response()->json([
        'message' => 'Estudiantes del curso',
        'datos' => $estudiantes
        ], 200);
    }


    public function enroll(Academy $academy, Course $course, string $id){

        $this->authorize('enroll', $course);


        // Compruebo que el estudiante exista realmente
        $estudiante = Student::findOrFail($id);

        if(!$estudiante){
             return response()->json([
            'message' => 'Este estudiante no existe.'
            ], 404);  
        }

        // Reviso la existencia de la relación
        $is_apuntado = $course->students()->where('student_id',$id)->exists();
        if($is_apuntado){

            return response()->json([
            'message' => 'Este estudiante ya está apuntado a este curso'
            ], 400);  
        }

        // Si no hay relación previa, ejecuta la unión
        $course->students()->attach($estudiante);
        return response()->json([
            'message' => 'Estudiante apuntado correctamente',
            'datos' => $estudiante
            ], 200);
    }

     public function unenroll(Academy $academy, Course $course, string $id){

        $this->authorize('unenroll', $course);


        // Compruebo que el estudiante exista realmente
        $estudiante = Student::findOrFail($id);

       $is_apuntado = $course->students()->where('student_id',$id)->exists();

        if($is_apuntado){

        $course->students()->detach($estudiante);

        return response()->json([
            'message' => 'Estudiante desapuntado correctamente',
            'datos' => $estudiante
            ], 200);
        }

        return response()->json([
            'message' => 'El estudiante no forma parte de este curso'
            ], 400);
    }


}
