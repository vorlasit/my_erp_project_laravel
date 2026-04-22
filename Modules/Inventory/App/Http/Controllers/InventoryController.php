<?php

namespace Modules\Inventory\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Inventory\Models\Inventory;
use Modules\Inventory\Models\Product;


class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('inventory::moves');
    }
    public function store(Request $request)
    {
        //
    }
    // เพิ่มฟังก์ชันนี้เข้าไป
    public function show($id)
    {
        // เหมือนการเขียน self.env['product.product'].browse(id)
        $item = Product::findOrFail($id);

        return view('inventory::show', compact('item'));
    }
    public function create()
    {
        return view('inventory::create');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('inventory::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
