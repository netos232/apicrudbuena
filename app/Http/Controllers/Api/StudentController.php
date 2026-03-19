<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    /**
     * Listar todos los estudiantes
     */
    public function index()
    {
        $students = Student::all();
        
        if ($students->isEmpty()) {
            return response()->json([
                'message' => 'No hay estudiantes registrados',
                'status' => 404
            ], 404);
        }
        
        return response()->json($students, 200);
    }

    /**
     * Crear un nuevo estudiante con validación
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|max:255',
            'correo' => 'required|email|unique:students,correo',
            'telefono' => 'required|max:20',
            'lenguaje' => 'required|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Error en la validación',
                'errors' => $validator->errors(),
                'status' => 422
            ], 422);
        }

        $student = Student::create($request->all());
        
        return response()->json([
            'data' => $student,
            'message' => 'Estudiante creado exitosamente',
            'status' => 201
        ], 201);
    }

    /**
     * Mostrar un estudiante por ID
     */
    public function show($id)
    {
        $student = Student::find($id);
        
        if (!$student) {
            return response()->json([
                'message' => 'Estudiante no encontrado',
                'status' => 404
            ], 404);
        }
        
        return response()->json($student, 200);
    }

    /**
     * Actualizar un estudiante (PUT)
     */
    public function update(Request $request, $id)
    {
        $student = Student::find($id);
        
        if (!$student) {
            return response()->json([
                'message' => 'Estudiante no encontrado',
                'status' => 404
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nombre' => 'required|max:255',
            'correo' => 'required|email|unique:students,correo,' . $id,
            'telefono' => 'required|max:20',
            'lenguaje' => 'required|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Error en la validación',
                'errors' => $validator->errors(),
                'status' => 422
            ], 422);
        }

        $student->update($request->all());
        
        return response()->json([
            'data' => $student,
            'message' => 'Estudiante actualizado exitosamente',
            'status' => 200
        ], 200);
    }

    /**
     * Actualización parcial de un estudiante (PATCH)
     */
    public function updatePartial(Request $request, $id)
    {
        $student = Student::find($id);
        
        if (!$student) {
            return response()->json([
                'message' => 'Estudiante no encontrado',
                'status' => 404
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nombre' => 'sometimes|max:255',
            'correo' => 'sometimes|email|unique:students,correo,' . $id,
            'telefono' => 'sometimes|max:20',
            'lenguaje' => 'sometimes|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Error en la validación',
                'errors' => $validator->errors(),
                'status' => 422
            ], 422);
        }

        $student->update($request->all());
        
        return response()->json([
            'data' => $student,
            'message' => 'Estudiante actualizado parcialmente',
            'status' => 200
        ], 200);
    }

    /**
     * Eliminar un estudiante
     */
    public function destroy($id)
    {
        $student = Student::find($id);
        
        if (!$student) {
            return response()->json([
                'message' => 'Estudiante no encontrado',
                'status' => 404
            ], 404);
        }
        
        $student->delete();
        
        return response()->json([
            'message' => 'Estudiante eliminado exitosamente',
            'status' => 200
        ], 200);
    }
}
