<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Exam;

class QuestionController extends Controller
{

    public function index(Request $request)
    {
        $totalQuestions = Question::count();
        $query = Question::join('exams', 'questions.exam_id', '=', 'exams.id')
            ->select('questions.*');
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('question', 'like', '%' . $request->search . '%')
                    ->orwhere('exams.title', 'like', '%' . $request->search . '%');
            });
        }
        $questions = $query->latest()->paginate(10);
        $filterQuestions = $request->filled('search')
            ? $questions->total()
            : 0;

        return view('admin.questions.index', compact(
            'questions',
            'totalQuestions',
            'filterQuestions'
        ));
    }

    public function create()
    {
        $exams = Exam::where('status',1)->get();
        return view('admin.questions.add',compact('exams'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'exam_id' => 'required',
            'question' => 'required',
            'option_a' => 'required',
            'option_b' => 'required',
            'option_c' => 'required',
            'option_d' => 'required',
            'correct_answer' => 'required|in:A,B,C,D',
            // 'question_time' => 'required|numeric|min:1',
        ]);

        Question::create($request->all());

        return redirect()->route('admin.questions')->with('success', 'Question added successfully');
    }

    public function edit($id)
    {
        $question = Question::findOrFail($id);
        $exams = Exam::where('status',1)->get();

        return view('admin.questions.edit', compact('question','exams'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'exam_id' => 'required',
            'question' => 'required',
            'option_a' => 'required',
            'option_b' => 'required',
            'option_c' => 'required',
            'option_d' => 'required',
            'correct_answer' => 'required|in:A,B,C,D',
            // 'question_time' => 'required|numeric|min:1',
        ]);

        $question = Question::findOrFail($id);
        $question->update($request->all());

        return redirect()->route('admin.questions')->with('success', 'Question updated successfully');
    }

    public function delete($id)
    {
        Question::findOrFail($id)->delete();

        return back()->with('success', 'Question deleted successfully');
    }
}