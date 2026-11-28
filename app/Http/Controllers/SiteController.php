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

        return back()->with('success', 'Thanks! Pierstead will follow up within one business day.');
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
            'foundation-assessment' => [
                'title' => 'Foundation Assessment',
                'summary' => 'Elevations, crack mapping, and moisture notes before repair.',
                'body' => 'Pierstead documents differential settlement and soil clues so the repair scope matches the house — not a generic pier count.',
                'image' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=80',
            ],
            'helical-pier-install' => [
                'title' => 'Helical Pier Install',
                'summary' => 'Engineered piers driven to load-bearing strata.',
                'body' => 'We log torque and depth on every pier so inspectors and lenders see the work, not just a finished lift.',
                'image' => 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1600&q=80',
            ],
            'slab-leveling' => [
                'title' => 'Slab Leveling',
                'summary' => 'Mudjacking or poly lift for sunken interior slabs.',
                'body' => 'Interior floors and garage slabs get measured before and after so homeowners see the lift in numbers.',
                'image' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1600&q=80',
            ],
            'crawlspace-stabilization' => [
                'title' => 'Crawlspace Stabilization',
                'summary' => 'Piers, supports, and vapor control coordination.',
                'body' => 'Crawlspaces fail when moisture and structure are treated separately. Pierstead sequences both.',
                'image' => 'https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=1600&q=80',
            ],
            'drainage-correction' => [
                'title' => 'Drainage Correction',
                'summary' => 'Grading and drain lines that keep water off the footing.',
                'body' => 'We correct surface water paths that undermine foundation repairs.',
                'image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1600&q=80',
            ],
            'warranty-inspection' => [
                'title' => 'Warranty Inspection',
                'summary' => 'Post-repair elevation checks and documentation.',
                'body' => 'Scheduled follow-ups keep warranties honest and catch movement early.',
                'image' => 'https://images.unsplash.com/photo-1590496793929-36417d311cb4?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
