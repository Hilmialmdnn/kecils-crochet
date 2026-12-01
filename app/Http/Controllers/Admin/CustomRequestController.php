<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\CustomRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomRequestController extends Controller
{
    public function index()
    {
        return view('admin.custom', ['requests' => CustomRequest::latest()->paginate(15)]);
    }

    public function update(Request $r, CustomRequest $customRequest)
    {
        $r->validate(['status' => ['required', Rule::in(array_keys(CustomRequest::STATUSES))]]);
        $customRequest->update(['status' => $r->status]);
        return back()->with('ok', 'Status diubah.');
    }
}
