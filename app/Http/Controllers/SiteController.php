<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Ridgebatch Kitchen will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'chili-oils' => [
                'title' => 'Small-Batch Chili Oils',
                'summary' => 'Infused oils packed for specialty shelves and chef accounts.',
                'body' => 'Ridgebatch logs pepper grade, infusion time, and seal checks on every oil lot.',
                'image' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1600&q=80',
            ],
            'hot-sauces' => [
                'title' => 'Hot Sauce Runs',
                'summary' => 'Fermented and cooked sauces with heat notes buyers can reorder.',
                'body' => 'Sauce lots store Scoville targets and salt balances so reorders match the sample.',
                'image' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1600&q=80',
            ],
            'pantry-preserves' => [
                'title' => 'Pantry Preserves',
                'summary' => 'Fruit and vegetable preserves for markets and gift sets.',
                'body' => 'Preserve jobs track Brix and jar fill temps before cases leave the dock.',
                'image' => 'https://images.unsplash.com/photo-1490818387583-1baba5e638af?auto=format&fit=crop&w=1600&q=80',
            ],
            'granola-mixes' => [
                'title' => 'Granola Mix Batches',
                'summary' => 'Oven batches bagged for retail and cafe wholesale.',
                'body' => 'Granola runs reserve oven windows so bake profiles stay consistent week to week.',
                'image' => 'https://images.unsplash.com/photo-1466637574441-749b8f19452f?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-label' => [
                'title' => 'Private Label Pack',
                'summary' => 'Co-packed jars with your brand and approved recipes.',
                'body' => 'Private-label runs reserve kettle time and print-ready labels on the job record.',
                'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-cases' => [
                'title' => 'Wholesale Case Sales',
                'summary' => 'Case pricing for markets, delis, and distributors.',
                'body' => 'Wholesale orders include pallet notes and route dates so docks are not guessing.',
                'image' => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
