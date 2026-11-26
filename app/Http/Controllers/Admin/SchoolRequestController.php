<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SchoolRequestController extends Controller
{
    public function index(Request $request): View
    {
        $requests = SchoolRequest::with(['user', 'package'])->latest()->paginate(15);

        return view('admin.school-requests.index', compact('requests'));
    }

    public function show(SchoolRequest $schoolRequest): View
    {
        $schoolRequest->load(['user', 'package', 'reviewer', 'order']);

        return view('admin.school-requests.show', compact('schoolRequest'));
    }

    public function approve(Request $request, SchoolRequest $schoolRequest) {}

    public function reject(Request $request, SchoolRequest $schoolRequest) {}
}
