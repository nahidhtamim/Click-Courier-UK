<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        $faqs = Faq::orderBy('sort_order')->get();
        return view('admin.faqs.index', compact('faqs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:500',
            'answer' => 'required|string',
        ]);

        $maxOrder = Faq::max('sort_order') ?? 0;
        $validated['sort_order'] = $maxOrder + 1;

        Faq::create($validated);

        return back()->with('success', 'FAQ added successfully.');
    }

    public function update(Request $request, Faq $faq)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:500',
            'answer' => 'required|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $faq->update($validated);

        return back()->with('success', 'FAQ updated successfully.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();
        return back()->with('success', 'FAQ deleted successfully.');
    }

    public function move(Request $request, Faq $faq)
    {
        $validated = $request->validate(['direction' => 'required|in:up,down']);

        $ids = Faq::orderBy('sort_order')->orderBy('id')->pluck('id')->all();
        $from = array_search($faq->id, $ids);
        $to = $validated['direction'] === 'up' ? $from - 1 : $from + 1;

        if (isset($ids[$to])) {
            [$ids[$from], $ids[$to]] = [$ids[$to], $ids[$from]];

            foreach ($ids as $index => $id) {
                Faq::where('id', $id)->update(['sort_order' => $index + 1]);
            }
        }

        return back()->with('success', 'FAQ order updated.');
    }
}
