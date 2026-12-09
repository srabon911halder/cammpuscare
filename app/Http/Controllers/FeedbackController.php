<?php
namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function store(Request $request, Complaint $complaint)
    {
        abort_unless($complaint->student_id === $request->user()->id && $complaint->status === 'Resolved',403);
        $data=$request->validate(['rating'=>'required|integer|min:1|max:5','comment'=>'nullable|string|max:1000']);
        $complaint->feedback()->updateOrCreate(
            ['complaint_id'=>$complaint->id],
            ['student_id'=>$request->user()->id]+$data
        );
        return back()->with('success','Thank you for your feedback.');
    }
}
