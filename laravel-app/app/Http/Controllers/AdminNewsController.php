<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use App\Http\Requests\NewsRequest;

class AdminNewsController extends Controller
{
    public function index()
    {
        $news = News::latest()->paginate(10);
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(NewsRequest $request)
    {
        $data = $request->validated();
        if($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news','public');
        }
        $data['user_id'] = auth()->id();
        $data['published_at'] = $data['published_at'] ?? now();
        News::create($data);

        return redirect()->route('admin.news.index')->with('status', 'Nieuwsitem aangemaakt');
    }

    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(NewsRequest $request, News $news)
    {
        $data = $request->validated();
        if($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news','public');
        }
        $news->update($data);
        return redirect()->route('admin.news.index')->with('status', 'Nieuwsitem bijgewerkt');
    }

    public function destroy(News $news)
    {
        $news->delete();
        return redirect()->route('admin.news.index')->with('status','Nieuwsitem verwijderd');
    }
}
