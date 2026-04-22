<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::with('category', 'user')->latest()->paginate(10);
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        $category = Category::all();
        return view('admin.news.create', compact('category'));
    }

    public function uploadImage(Request $request)
    {
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('uploads/images', $fileName, 'public');
            return response()->json([
                'url' => asset('storage/uploads/images/' . $fileName),
                'filename' => $fileName
            ]);
        }
        return response()->json(['error' => 'gagal mengupload gambar'], 500);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'category' => 'required',
            'image' => 'required',
            'content' => 'required'
        ]);
        // dd($validated);
        $data = [
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'category_id' => $request->category,
            'image' => $request->image,
            'content' => $request->content,
            'user_id' => 1
        ];
        $save = News::create($data);
        // dd($save);
        return redirect()->route('news.index')->with('success', 'Berita berhasil disimpan');
    }
    public function edit($id)
    {
        $news = News::find($id);
        $category = Category::all();
        return view('admin.news.edit', compact('news', 'category'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'category' => 'required',
            'content' => 'required'
        ]);

        $news = News::find($id);

        if ($request->hasFile('image')) {
            if ($news->image && file_exists(public_path('storage/uploads/images/' . $news->image))) {
                unlink(public_path('storage/uploads/images/' . $news->image));
            }

            $file = $request->file('image');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('uploads/images', $fileName, 'public');

            $news->image = $fileName;
        }

        $news->title = $request->title;
        $news->slug = Str::slug($request->title);
        $news->category_id = $request->category;
        $news->content = $request->content;
        $news->image = $request->image;
        $news->user_id = 1;
        $news->save();

        return redirect()->route('news.index')->with('success', 'Berita berhasil diperbarui');
    }
    public function destroy($id)
    {
        $news = News::find($id);
        if ($news->image && file_exists(public_path('storage/uploads/images/' . $news->image))) {
            unlink(public_path('storage/uploads/images/' . $news->image));
        }
        $news->delete();
        return redirect()->route('news.index')->with('success', 'Berita berhasil dihapus');
    }


}