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

        return back()->with('success', 'Thanks! Swiftpocket will confirm a rider ETA shortly.');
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
            'same-day-courier' => [
                'title' => 'Same-Day Courier',
                'summary' => 'Priority pickup-to-drop with photo POD and signature capture.',
                'body' => 'Swiftpocket assigns the nearest rider, posts ETA windows, and attaches delivery photos to the job.',
                'image' => 'https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1600&q=80',
            ],
            'scheduled-loop' => [
                'title' => 'Scheduled Loop',
                'summary' => 'Recurring office loops with reserved time blocks.',
                'body' => 'Scheduled loops lock rider capacity so weekly packets are not bumped by random rush jobs.',
                'image' => 'https://images.unsplash.com/photo-1580674285054-bed31e145f59?auto=format&fit=crop&w=1600&q=80',
            ],
            'medical-specimen' => [
                'title' => 'Medical Specimen',
                'summary' => 'Temperature-noted specimen runs with chain-of-custody fields.',
                'body' => 'Medical jobs log pickup time, cooler status, and lab receipt signatures.',
                'image' => 'https://images.unsplash.com/photo-1578574577315-52ac1753fb67?auto=format&fit=crop&w=1600&q=80',
            ],
            'legal-document-drop' => [
                'title' => 'Legal Document Drop',
                'summary' => 'Court and firm drops with confidential handling notes.',
                'body' => 'Legal drops keep sealed-bag notes and recipient names on the route record.',
                'image' => 'https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1600&q=80',
            ],
            'warehouse-will-call' => [
                'title' => 'Warehouse Will-Call',
                'summary' => 'Will-call pickups staged with dock contacts.',
                'body' => 'Will-calls reserve dock windows and store pickup photos so warehouses confirm the right parcel.',
                'image' => 'https://images.unsplash.com/photo-1605745341112-85968b19335b?auto=format&fit=crop&w=1600&q=80',
            ],
            'multi-stop-route' => [
                'title' => 'Multi-Stop Route',
                'summary' => 'Optimized Eastside multi-stop runs with stop-level POD.',
                'body' => 'Multi-stop routes sequence Bellevue and Redmond stops with per-stop signatures.',
                'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
