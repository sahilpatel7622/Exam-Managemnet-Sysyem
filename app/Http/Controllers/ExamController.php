<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\Question;
use App\Models\Result;
use App\Models\UserAnswer;

class ExamController extends Controller
{
    public function index(Request $request)
    {
        $totalExams = Exam::count();
        $query = Exam::query();
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('duration', 'like', '%' . $request->search . '%');
            });
        }
        $exams = $query->latest()->paginate(10);
        $filterExams = $request->filled('search')
            ? $exams->total()
            : 0;
        return view('admin.exams.index', compact(
            'exams',
            'totalExams',
            'filterExams'
        ));
    }

    public function create()
    {
        return view('admin.exams.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required|numeric',
            'status' => 'required',
        ]);

        Exam::create([
            'title' => $request->title,
            'description' => $request->description,
            'duration' => $request->duration,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.exams')->with('success','Exam added successfully');
    }

    public function edit($id)
    {
        $exam = Exam::findOrFail($id);
        return view('admin.exams.edit', compact('exam'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required|numeric',
            'status' => 'required',
        ]);

        $exam = Exam::findOrFail($id);

        $exam->update([
            'title' => $request->title,
            'description' => $request->description,
            'duration' => $request->duration,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.exams')->with('success','Exam updated successfully');
    }

    public function delete($id)
    {
        Exam::findOrFail($id)->delete();
        return back()->with('success','Exam deleted successfully');
    }


    // User Side Available Exam

    public function availableExam()
    {
        $exams = Exam::where('status', 1)->latest()->paginate(10);
        return view('user.available-exams', compact('exams'));
    }

    // Start Exam
    public function start($id)
    {
        $exam = Exam::findOrFail($id);
        $questions = Question::where('exam_id', $id)->get();
        return view('user.start-exam', compact('exam', 'questions'));
    }

    // Submit Exam
    public function submit(Request $request, $id)
    {
        $exam = Exam::findOrFail($id);
        $questions = Question::where('exam_id', $id)->get();

        $total = $questions->count();
        $correct = 0;
        $wrong = 0;

        foreach ($questions as $question) {
            $selected = $request->answer[$question->id] ?? null;
            if ($selected && $selected == $question->correct_answer) {
                $correct++;
            } else {
                $wrong++;
            }
        }
        $score = $correct;

        $result = Result::create([
            'user_id' => session('user_id'),
            'exam_id' => $exam->id,
            'total_questions' => $total,
            'correct_answers' => $correct,
            'wrong_answers' => $wrong,
            'score' => $score,
        ]);

        foreach ($questions as $question) {
            $selected = $request->answer[$question->id] ?? 'Not Answered';
            UserAnswer::create([
                'result_id'   => $result->id,
                'user_id'     => session('user_id'),
                'exam_id'     => $exam->id,
                'question_id' => $question->id,
                'user_answer' => $selected,
                'is_correct'  => $selected == $question->correct_answer ? 1 : 0,
            ]);
        }

        return view('user.result', compact(
            'exam',
            'total',
            'correct',
            'wrong',
            'score',
            'result'
        ));
    }

}