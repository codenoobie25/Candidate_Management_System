<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Candidate;

class CandidateController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $candidates = Candidate::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('First_name', 'like', "%{$search}%")
                        ->orWhere('Middle_name', 'like', "%{$search}%")
                        ->orWhere('Last_name', 'like', "%{$search}%")
                        ->orWhere('Gender', 'like', "%{$search}%")
                        ->orWhere('Position', 'like', "%{$search}%")
                        ->orWhere('Party_list', 'like', "%{$search}%");
                });
            })
            ->get();

        return view('index', compact('candidates', 'search'));
    }
    public function save(Request $request)
    {

        Candidate::created(
            [
                'First_Name' => $request->first_name,
                'Middle_Name' => $request->middle_name,
                'Last_name' => $request->last_name,
                'Gender' => $request->gender,
                'Address' => $request->address,
                'Position' => $request->position,
                'Party_list' => $request->party_list

            ]
        );
        return redirect('/candidate');
    }
    public function edit($id)
    {
        $candidate = Candidate::find($id);
        return view('edit', compact('candidate'));
    }
    public function update(Request $request, $id)
    {
        $candidate = Candidate::findOrFail($id);
        $candidate->update([
            'First_Name' => $request->first_name,
            'Middle_Name' => $request->middle_name,
            'Last_name' => $request->last_name,
            'Gender' => $request->gender,
            'Address' => $request->address,
            'Position' => $request->position,
            'Party_list' => $request->party_list
        ]);
        return redirect('/candidate');
    }
    public function destroy($id)
    {
        $candidate = Candidate::findOrFail($id);
        $candidate->delete();
        return redirect('/candidate');
    }
}
