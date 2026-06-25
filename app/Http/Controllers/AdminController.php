<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use App\Models\Result;
use App\Models\Exam;
use App\Models\Question;
use Yajra\DataTables\Facades\DataTables;


class AdminController extends Controller
{
    public function login()
    {
        if (session()->has('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.index');
    }

    public function login_store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if ($admin && $request->password == $admin->password) {

            session([
                'admin_id' => $admin->id,
                'admin_name' => $admin->name,
                'admin_logged_in' => true,
            ]);

            return redirect()->route('admin.dashboard')
            ->with('success', 'Admin Login Successfully!');
        }

        return back()->with('error', 'Invalid Email or Password');
    }

    public function dashboard()
    {

        $totalUsers = User::count();
        $totalExams = Exam::count();
        $totalQuestions = Question::count();
        $totalResults = Result::count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalExams',
            'totalQuestions',
            'totalResults'
        ));
    }

    public function logout()
    {
        Session::forget(['admin_id', 'admin_name', 'admin_logged_in']);
        return redirect()->route('admin.login')->with('success', 'Logout successfully');
    }

    public function users(Request $request)
    {
        $totalUsers = User::count();
        $query = User::query();
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                ->orWhere('email', 'like', '%'.$search.'%')
                ->orWhere('number', 'like', '%'.$search.'%');
            });
        }
        $users = $query->latest()->paginate(10);
        $filterUsers = $request->filled('search')
            ? $users->total()
            : 0;
        return view('admin.user', compact(
            'users',
            'totalUsers',
            'filterUsers'
        ));
    }

    public function user_delete($id)
    {
        User::findOrFail($id)->delete();

        return redirect()->route('admin.users')
                ->with('success','User deleted successfully.');
    }

}