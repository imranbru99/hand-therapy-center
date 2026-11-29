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

        return back()->with('success', 'Thanks! Tendora will follow up within one business day.');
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
            'post-op-hand-rehab' => [
                'title' => 'Post-Op Hand Rehab',
                'summary' => 'Protocol-driven therapy after surgery.',
                'body' => 'Tendora stores surgeon phases, ROM gates, and pain notes on the recovery board.',
                'image' => 'https://images.unsplash.com/photo-1576765608866-5b51046452be?auto=format&fit=crop&w=1600&q=80',
            ],
            'custom-splinting' => [
                'title' => 'Custom Splinting',
                'summary' => 'Orthoses with fit and wear guidance.',
                'body' => 'Splint files attach fit adjustments, material notes, and wear schedules on one plan.',
                'image' => 'https://images.unsplash.com/photo-1581594693702-fbdc51b2763b?auto=format&fit=crop&w=1600&q=80',
            ],
            'fracture-recovery' => [
                'title' => 'Fracture Recovery',
                'summary' => 'Mobility and strength progression after immobilization.',
                'body' => 'Fracture plans publish next ROM goals and brace changes beside the visit schedule.',
                'image' => 'https://images.unsplash.com/photo-1581056771107-24ca5f033842?auto=format&fit=crop&w=1600&q=80',
            ],
            'tendon-repair-rehab' => [
                'title' => 'Tendon Repair Rehab',
                'summary' => 'Careful load progressions after tendon surgery.',
                'body' => 'Tendon jobs track protection phases, scar care, and next strengthening clocks.',
                'image' => 'https://images.unsplash.com/photo-1576765608535-5f04d1e3d045?auto=format&fit=crop&w=1600&q=80',
            ],
            'repetitive-strain-recovery' => [
                'title' => 'Repetitive-Strain Recovery',
                'summary' => 'RSI and overuse pathways for work and daily function.',
                'body' => 'RSI jobs attach ergonomic notes and symptom triggers to the plan.',
                'image' => 'https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?auto=format&fit=crop&w=1600&q=80',
            ],
            'return-to-work-conditioning' => [
                'title' => 'Return-to-Work Conditioning',
                'summary' => 'Grip and task tolerance for job demands.',
                'body' => 'Work-conditioning visits store lifting limits, tolerance milestones, and employer notes.',
                'image' => 'https://images.unsplash.com/photo-1554224154-26032ffc0d07?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
