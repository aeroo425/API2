<?php
namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // GET /api/students
    public function index() {
        $students = Student::all();
        return response()->json($students, 200);
    }

    // GET /api/students/{id}
    public function show($id) {
        $student = Student::find($id);
        if (!$student) {
            return response()->json(['message' => 'Student not found'], 404);
        }
        return response()->json($student, 200);
    }

    // POST /api/students
    public function store(Request $request) {
        $validated = $request->validate([
            'name'  => 'required|string',
            'nim'   => 'required|unique:students',
            'email' => 'required|email|unique:students',
            
        ]);
        $student = Student::create($validated);
        return response()->json($student, 201);
    }

    // PUT /api/students/{id}
    public function update(Request $request, $id) {
        $student = Student::find($id);
        if (!$student) {
            return response()->json(['message' => 'Student not found'], 404);
        }
        $student->update($request->all());
        return response()->json($student, 200);
    }

    // DELETE /api/students/{id}
    public function destroy($id) {
        $student = Student::find($id);
        if (!$student) {
            return response()->json(['message' => 'Student not found'], 404);
        }
        $student->delete();
        return response()->json(['message' => 'Student deleted successfully'], 200);
    }
}
