<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Http\Request;

class AttributeValueController extends Controller
{
    public function create(Attribute $attribute)
    {
        return view('dashboard.admin.attributes.values.create', compact('attribute'));
    }

    public function store(Request $request, Attribute $attribute)
    {
        $request->validate([
            'value' => 'required|string|max:255',
        ]);

        $attribute->values()->create($request->only('value'));

        return redirect()->route('dashboard.admin.attributes.index')
            ->with('success', 'Attribute value added successfully.');
    }

    public function edit(AttributeValue $value)
    {
        return view('dashboard.admin.attributes.values.edit', compact('value'));
    }

    public function update(Request $request, AttributeValue $value)
    {
        $request->validate([
            'value' => 'required|string|max:255',
        ]);

        $value->update($request->only('value'));

        return redirect()->route('dashboard.admin.attributes.index')
            ->with('success', 'Attribute value updated successfully.');
    }

    public function destroy(AttributeValue $value)
    {
        $value->delete();

        return redirect()->route('dashboard.admin.attributes.index')
            ->with('success', 'Attribute value deleted successfully.');
    }
}
