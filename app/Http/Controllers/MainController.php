<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        $content = News::with('category')->paginate(3);
        $latestNews = News::latest()->take(4)->get(); // ambil 4 berita terbaru

        return view('beranda', [
            'content' => $content,
            'latestNews' => $latestNews
        ]);
    }
}