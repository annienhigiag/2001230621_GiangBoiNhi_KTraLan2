<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TinTuc;
use App\Models\Category;
use Illuminate\Http\Request;

class TinTucController extends Controller
{
    public function index()
    {
        $dsTin = TinTuc::with('category')->latest('id')->paginate(10);
        return view('admin.tintuc.index', compact('dsTin'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.tintuc.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tieude' => 'required|max:200',
            'tomtat' => 'nullable|max:300',
            'noidung' => 'required',
            'category_id' => 'nullable|exists:categories,id',
            'hinhanh' => 'nullable|string|max:100',
        ]);

        $validated['ngaydang'] = now();

        TinTuc::create($validated);

        return redirect()->route('admin.tin.index')->with('success', 'Thêm bài viết mới thành công!');
    }

    public function edit($id)
    {
        $tin = TinTuc::findOrFail($id);
        $categories = Category::all();
        return view('admin.tintuc.edit', compact('tin', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $tin = TinTuc::findOrFail($id);

        $validated = $request->validate([
            'tieude' => 'required|max:200',
            'tomtat' => 'nullable|max:300',
            'noidung' => 'required',
            'category_id' => 'nullable|exists:categories,id',
            'hinhanh' => 'nullable|string|max:100',
        ]);

        $tin->update($validated);

        return redirect()->route('admin.tin.index')->with('success', 'Cập nhật bài viết thành công!');
    }

    public function destroy($id)
    {
        $tin = TinTuc::findOrFail($id);
        $tin->delete();

        return redirect()->route('admin.tin.index')->with('success', 'Xóa bài viết thành công!');
    }
}
