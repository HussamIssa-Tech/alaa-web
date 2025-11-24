<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quizs; // استدعاء الموديل الصحيح

class QuizsController extends Controller
{
    // صفحة عرض كل الاختبارات
    public function index()
    {
        $quizzes = Quizs::all();
        return view('quizzes.index', compact('quizzes'));
    }

    // صفحة إضافة اختبار جديد
    public function create()
    {
        return view('quizzes.create');
    }

    // حفظ اختبار جديد
    public function store(Request $request)
    {
        $imageName = null;

        if ($request->hasFile('Image')) {
            $imageName = time() . '.' . $request->Image->extension();
            $request->Image->move(public_path('uploads'), $imageName);
        }

        Quizs::create([
            'Number' => $request->Number,
            'Name' => $request->Name,
            'Image' => $imageName,
        ]);

        return redirect()->route('quizzes.index');
    }

    public function edit($id)
    {
        $quiz = Quizs::findOrFail($id);
        return view('quizzes.edit', compact('quiz'));
    }

    public function update(Request $request, $id)
    {
        $quiz = Quizs::findOrFail($id);

        $imageName = $quiz->Image;

        if ($request->hasFile('Image')) {
            $imageName = time() . '.' . $request->Image->extension();
            $request->Image->move(public_path('uploads'), $imageName);
        }

        $quiz->update([
            'Number' => $request->Number,
            'Name' => $request->Name,
            'Image' => $imageName,
        ]);

        return redirect()->route('quizzes.index');
    }

    public function destroy($id)
    {
        Quizs::destroy($id);
        return redirect()->route('quizzes.index');
    }
}
