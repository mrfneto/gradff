<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Inertia\Inertia;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $menus = Menu::query()
        ->when($search, fn($query) =>
            $query->where('title', 'like', "%{$search}%")
        )->orderBy('order')
        ->orderBy('title')
        ->paginate(10)->through(fn ($menu) => [
            'id' => $menu->id,
            'title' => $menu->title,
            'slug' => $menu->slug,
            'order' => $menu->order,
            'active' => $menu->active,
            'created_at' => $menu->created_at->format('d/m/y'),
        ]);

        return Inertia::render('Menu/Index', [
            'menus' => $menus,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Menu/Form', [
            'menu' => null
            // 'menu' => [
            //     'id' => null,
            //     'name' => '',
            //     'slug' => '',
            //     'order' => 0,
            //     'active' => true
            // ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $data = $request->validate([
            'title'  => ['required', 'string', 'max:255', 'unique:menus,slug'],
            'active' => ['boolean'],
            'order'  => ['nullable', 'integer'],
        ]);

        Menu::create($data);

        return redirect()->route('menus.index')
            ->with('success', 'Menu criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Menu $menu)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $menu)
    {
        return Inertia::render('Menu/Form', [
            'menu' => $menu,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Menu $menu)
    {
         $data = $request->validate([
            'title'  => ['required', 'string', 'max:255', 'unique:menus,slug,' . $menu->id],
            'active' => ['boolean'],
            'order'  => ['nullable', 'integer'],
        ]);

        $menu->update($data);

        return redirect()->route('menus.index')
            ->with('success', 'Menu atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Menu $menu)
    {
         $menu->delete();

        return redirect()->route('menus.index')
            ->with('success', 'Menu removido com sucesso!');
    }
}
