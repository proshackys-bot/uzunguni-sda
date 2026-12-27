public function storeTangazo(Request $request)
{
    $validated = $request->validate([
        'title' => 'nullable|string|max:255',
        'content' => 'nullable|string',
        'expiry_date' => 'nullable|date',
        'image' => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')->store('tangazo', 'public');
    }

    if (empty($validated['title']) && empty($validated['content']) && empty($validated['image'])) {
        return back()->withErrors(['title' => 'Weka angalau picha au maandishi.'])->withInput();
    }

    Tangazo::create($validated);
    return back()->with('success', 'Tangazo limepandishwa.');
}