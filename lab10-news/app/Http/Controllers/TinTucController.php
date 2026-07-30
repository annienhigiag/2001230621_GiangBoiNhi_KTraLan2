<?php

namespace App\Http\Controllers;

use App\Models\TinTuc;
use App\Models\Category;
use Illuminate\Http\Request;

class TinTucController extends Controller
{
    /**
     * Display a listing of the news articles.
     */
    public function index(Request $request)
    {
        $query = TinTuc::with('category')->orderByDesc('ngaydang')->orderByDesc('id');

        // Bài 07: Tìm kiếm theo tiêu đề hoặc tóm tắt
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('tieude', 'like', '%' . $search . '%')
                  ->orWhere('tomtat', 'like', '%' . $search . '%');
            });
        }

        // Bài 05: Lọc theo danh mục
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        $dsTin = $query->paginate(6)->withQueryString();
        $categories = Category::all();

        return view('tintuc.index', compact('dsTin', 'categories'));
    }

    /**
     * Display the specified news article.
     */
    public function show($id)
    {
        $tin = TinTuc::with('category')->findOrFail($id);
        
        // Bài viết liên quan cùng danh mục
        $tinLienQuan = TinTuc::where('category_id', $tin->category_id)
            ->where('id', '!=', $tin->id)
            ->latest('ngaydang')
            ->take(3)
            ->get();

        return view('tintuc.chitiet', compact('tin', 'tinLienQuan'));
    }
}
