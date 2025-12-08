<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class MenuController extends Controller
{
    public function index(): Response
    {
        $menus = Menu::with(['items' => function ($query) {
            $query->whereNull('parent_id')->with('children')->orderBy('order');
        }])->get();

        return Inertia::render('Admin/Menus/Index', [
            'menus' => $menus,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Menus/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'in:header,footer,sidebar'],
        ]);

        Menu::create($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil dibuat');
    }

    public function edit(Menu $menu): Response
    {
        $menu->load(['items' => function ($query) {
            $query->whereNull('parent_id')->with('children')->orderBy('order');
        }]);

        // Get available resources for linking
        $pages = Page::select('id', 'title')->where('status', 'published')->get();
        $posts = Post::select('id', 'title')->where('type', 'post')->where('status', 'published')->take(50)->get();

        return Inertia::render('Admin/Menus/Edit', [
            'menu' => $menu,
            'pages' => $pages,
            'posts' => $posts,
        ]);
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'in:header,footer,sidebar'],
        ]);

        $menu->update($data);

        return redirect()->back()->with('success', 'Menu berhasil diperbarui');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $menu->items()->delete();
        $menu->delete();

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil dihapus');
    }

    public function addItem(Request $request, Menu $menu): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'url' => ['required', 'string', 'max:500'],
            'target' => ['nullable', 'in:_self,_blank'],
            'parent_id' => ['nullable', 'exists:menu_items,id'],
        ]);

        $data['menu_id'] = $menu->id;
        $data['order'] = MenuItem::where('menu_id', $menu->id)
            ->where('parent_id', $data['parent_id'] ?? null)
            ->max('order') + 1;

        MenuItem::create($data);

        return redirect()->back()->with('success', 'Item menu berhasil ditambahkan');
    }

    public function updateItem(Request $request, MenuItem $item): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'url' => ['required', 'string', 'max:500'],
            'target' => ['nullable', 'in:_self,_blank'],
        ]);

        $item->update($data);

        return redirect()->back()->with('success', 'Item menu berhasil diperbarui');
    }

    public function deleteItem(MenuItem $item): RedirectResponse
    {
        // Delete children first
        $item->children()->delete();
        $item->delete();

        return redirect()->back()->with('success', 'Item menu berhasil dihapus');
    }

    public function updateOrder(Request $request, Menu $menu): RedirectResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array'],
            'items.*.id' => ['required', 'exists:menu_items,id'],
            'items.*.order' => ['required', 'integer'],
            'items.*.parent_id' => ['nullable', 'exists:menu_items,id'],
        ]);

        foreach ($data['items'] as $item) {
            MenuItem::where('id', $item['id'])->update([
                'order' => $item['order'],
                'parent_id' => $item['parent_id'],
            ]);
        }

        return redirect()->back()->with('success', 'Urutan menu berhasil diperbarui');
    }
}
