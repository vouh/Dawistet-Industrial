<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\InputRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Product categories, managed from Settings. */
class CategoryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, 'category');
        $data['sort_order'] = (int) Category::max('sort_order') + 1;

        $category = Category::create($data);

        return back()->with('status', "Category “{$category->name}” added");
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $old = $category->name;
        $category->update($this->validated($request, 'category_'.$category->id, $category));

        return back()->with('status', $old === $category->name ? 'No changes' : "“{$old}” renamed to “{$category->name}”");
    }

    public function destroy(Category $category): RedirectResponse
    {
        $count = $category->products()->count();
        if ($count) {
            return back()->with('error', "“{$category->name}” still has {$count} ".str('product')->plural($count)
                .'. Move them to another category or delete them first.');
        }

        $category->delete();

        return back()->with('status', "Category “{$category->name}” deleted");
    }

    private function validated(Request $request, string $bag, ?Category $category = null): array
    {
        $request->merge(['name' => trim((string) $request->input('name'))]);

        return $request->validateWithBag($bag, [
            'name' => [...InputRules::text('80', required: true), Rule::unique('categories', 'name')->ignore($category)],
        ], ['name.unique' => 'There is already a category with that name.']);
    }
}
