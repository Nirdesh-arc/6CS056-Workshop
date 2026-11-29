<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StoreStudentRequest;
use App\Http\Requests\Student\UpdateStudentRequest;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
class StudentController extends Controller
{
/**
* Display a listing of students.
*/
public function index()
{
$students = Student::all();
return response()->json($students);
}
/**
* Store a newly created student.
*/
public function store(StoreStudentRequest $request)
{
$student = Student::create($request->validated());
return response()->json($student, 201);
}
/**
* Display the specified student.
*/
public function show(Student $student)
{
return response()->json($student);
}
/**
* Update the specified student.
*/
public function update(
UpdateStudentRequest $request,
Student $student
) {
$student->update($request->validated());
return response()->json($student->fresh());
}
/**
* Remove the specified student.
*/
public function destroy(Student $student): JsonResponse
{
$student->delete();
return response()->json(null, 204);
}
}