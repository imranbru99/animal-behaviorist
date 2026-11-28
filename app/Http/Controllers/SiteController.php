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

        return back()->with('success', 'Thanks! Calmtrail will follow up within one business day.');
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
            'reactivity-consult' => [
                'title' => 'Reactivity Consult',
                'summary' => 'In-home or outdoor coaching for leash reactivity and barrier frustration.',
                'body' => 'Calmtrail maps triggers, builds distance strategies, and leaves a week-one management plan so walks stop becoming daily crises.',
                'image' => 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=1600&q=80',
            ],
            'puppy-socialization' => [
                'title' => 'Puppy Socialization Plan',
                'summary' => 'Structured exposure calendars with welfare-first handling notes.',
                'body' => 'We pace novel people, surfaces, and sounds so puppies learn confidently without flooding.',
                'image' => 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1600&q=80',
            ],
            'feline-behavior' => [
                'title' => 'Feline Behavior Consult',
                'summary' => 'Litter box, scratching, and household stress plans for cats.',
                'body' => 'Cat cases start with medical rule-outs and environment mapping — not punishment myths.',
                'image' => 'https://images.unsplash.com/photo-1518717758536-85ae29035b6d?auto=format&fit=crop&w=1600&q=80',
            ],
            'separation-distress' => [
                'title' => 'Separation Distress Plan',
                'summary' => 'Graduated alone-time protocols with camera review checkpoints.',
                'body' => 'Plans include crate/safe-space setup and progress criteria so owners know when to advance.',
                'image' => 'https://images.unsplash.com/photo-1558788353-f76d92427f16?auto=format&fit=crop&w=1600&q=80',
            ],
            'multi-pet-conflict' => [
                'title' => 'Multi-Pet Conflict',
                'summary' => 'Resource and greeting protocols for households with tension.',
                'body' => 'We separate management from training so every animal gets recovery space while skills rebuild.',
                'image' => 'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1600&q=80',
            ],
            'virtual-progress' => [
                'title' => 'Virtual Progress Check',
                'summary' => 'Video follow-ups to adjust plans between in-person visits.',
                'body' => 'Short virtual checks keep momentum without waiting weeks for the next driveway slot.',
                'image' => 'https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
