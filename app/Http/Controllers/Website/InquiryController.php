<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\AdmissionInquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function index(Request $request)
    {
        $query = AdmissionInquiry::query();

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $inquiries = $query->latest()->paginate(15)->withQueryString();
        $counts = [
            'all' => AdmissionInquiry::count(),
            'new' => AdmissionInquiry::where('status', 'new')->count(),
            'contacted' => AdmissionInquiry::where('status', 'contacted')->count(),
            'enrolled' => AdmissionInquiry::where('status', 'enrolled')->count(),
            'closed' => AdmissionInquiry::where('status', 'closed')->count(),
        ];

        return view('admin.website.inquiries.index', compact('inquiries', 'counts'));
    }

    public function show(AdmissionInquiry $inquiry)
    {
        return view('admin.website.inquiries.show', compact('inquiry'));
    }

    public function updateStatus(Request $request, AdmissionInquiry $inquiry)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,contacted,enrolled,closed',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $inquiry->update($validated);

        return redirect()->back()->with('success', 'Inquiry status updated.');
    }

    public function destroy(AdmissionInquiry $inquiry)
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries.index')
            ->with('success', 'Inquiry deleted successfully.');
    }
}
