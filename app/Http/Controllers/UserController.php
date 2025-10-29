<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Mpdf\Mpdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\File;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $sortBy = $request->get('sort_by', 'id'); // default sort column
        $sortDirection = $request->get('sort_direction', 'desc'); // default direction

        $users = User::when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
            })
            ->orderBy($sortBy, $sortDirection)
            ->paginate(5)
            ->appends([
                'search' => $search,
                'sort_by' => $sortBy,
                'sort_direction' => $sortDirection,
            ]);

        return view('users.index', compact('users', 'search', 'sortBy', 'sortDirection'));
    }


    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users',
            'phone'       => 'required',
            'profile_pic' => 'nullable|image|mimes:jpg,jpeg,png',
            'resume'      => 'nullable|mimes:pdf,doc,docx',
        ]);

        $data = $request->only(['name', 'email', 'phone']);

        if ($request->hasFile('profile_pic')) {
            $data['profile_pic'] = $request->file('profile_pic')->store('profiles', 'public');
        }

        if ($request->hasFile('resume')) {
            $data['resume'] = $request->file('resume')->store('resumes', 'public');
        }

        User::create($data);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email,'.$user->id,
            'phone'       => 'required',
            'profile_pic' => 'nullable|image|mimes:jpg,jpeg,png',
            'resume'      => 'nullable|mimes:pdf,doc,docx',
        ]);

        $data = $request->only(['name', 'email', 'phone']);

        if ($request->hasFile('profile_pic')) {
            if ($user->profile_pic) Storage::disk('public')->delete($user->profile_pic);
            $data['profile_pic'] = $request->file('profile_pic')->store('profiles', 'public');
        }

        if ($request->hasFile('resume')) {
            if ($user->resume) Storage::disk('public')->delete($user->resume);
            $data['resume'] = $request->file('resume')->store('resumes', 'public');
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->profile_pic) Storage::disk('public')->delete($user->profile_pic);
        if ($user->resume) Storage::disk('public')->delete($user->resume);

        $user->delete();

        return back()->with('success', 'User deleted successfully.');
    }

    // CSV Export
    public function exportCSV()
    {
        $filename = 'users.csv';
        $users = User::all();

        $handle = fopen($filename, 'w+');
        fputcsv($handle, ['Name', 'Email', 'Phone']);

        foreach ($users as $user) {
            fputcsv($handle, [$user->name, $user->email, $user->phone]);
        }

        fclose($handle);
        return response()->download($filename)->deleteFileAfterSend(true);
    }

    // PDF Export
   public function exportPDF()
    {
        $users = User::all();

        $html = view('users.pdf', compact('users'))->render();

        $mpdf = new Mpdf();
        $mpdf->WriteHTML($html);
        return response($mpdf->Output('users.pdf', 'I'))
            ->header('Content-Type', 'application/pdf');
    }

}
