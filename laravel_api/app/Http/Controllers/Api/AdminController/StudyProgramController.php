<?php

namespace App\Http\Controllers\Api\AdminController;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudyProgramController extends Controller
{
    public function index()
    {
        $programs = StudyProgram::orderBy('created_at', 'desc')->get();
        return response()->json($programs);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'course_name' => 'required|string|max:500',
            'academy' => 'nullable|string|max:500',
            'country' => 'required|in:germany,canada,australia,uk,usa,netherlands,france,sweden,norway,finland,denmark,switzerland,ireland,new_zealand,singapore,japan,south_korea,italy,other',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $program = StudyProgram::create($request->all());
        return response()->json($program, 201);
    }

    public function show($id)
    {
        $program = StudyProgram::findOrFail($id);
        return response()->json($program);
    }

    public function update(Request $request, $id)
    {
        $program = StudyProgram::findOrFail($id);
        $program->update($request->all());
        return response()->json($program);
    }

    public function destroy($id)
    {
        $program = StudyProgram::findOrFail($id);
        $program->delete();
        return response()->json(['ok' => true]);
    }
}
