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

        return back()->with('success', 'Thanks! CoreHarbor will follow up within one business day.');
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
            'pelvic-floor-evaluation' => [
                'title' => 'Pelvic Floor Evaluation',
                'summary' => 'Initial assessment with symptom and function mapping.',
                'body' => 'CoreHarbor attaches goals, triggers, and baseline confidence notes to the opening plan.',
                'image' => 'https://images.unsplash.com/photo-1551076805-e88050ef6889?auto=format&fit=crop&w=1600&q=80',
            ],
            'postpartum-recovery' => [
                'title' => 'Postpartum Recovery',
                'summary' => 'Healing and strength progression after birth.',
                'body' => 'Postpartum jobs publish scar or mobility notes, lifting guidance, and next-stage goals.',
                'image' => 'https://images.unsplash.com/photo-1631217868264-e5b90bb7e305?auto=format&fit=crop&w=1600&q=80',
            ],
            'bladder-and-bowel-coaching' => [
                'title' => 'Bladder & Bowel Coaching',
                'summary' => 'Urgency, frequency, and bowel routine support.',
                'body' => 'Coaching visits tie tracking tools and home strategies to practical daily routines.',
                'image' => 'https://images.unsplash.com/photo-1516574186890-2f0fae0a7e6e?auto=format&fit=crop&w=1600&q=80',
            ],
            'pelvic-pain-support' => [
                'title' => 'Pelvic Pain Support',
                'summary' => 'Movement and down-training support for pelvic pain patterns.',
                'body' => 'Pain support plans attach symptom-response notes and tolerance progressions.',
                'image' => 'https://images.unsplash.com/photo-1581056771107-24aa2d72acd4?auto=format&fit=crop&w=1600&q=80',
            ],
            'prolapse-support' => [
                'title' => 'Prolapse Support',
                'summary' => 'Pressure-management and activity modification guidance.',
                'body' => 'Prolapse visits publish exercise cues, symptom checkpoints, and next recheck timing.',
                'image' => 'https://images.unsplash.com/photo-1538104277691-ec2d0b4b0a5b?auto=format&fit=crop&w=1600&q=80',
            ],
            'return-to-function-program' => [
                'title' => 'Return-to-Function Program',
                'summary' => 'Core, impact, and confidence progression for daily life and exercise.',
                'body' => 'Return plans track walking, lifting, and running milestones beside visit notes.',
                'image' => 'https://images.unsplash.com/photo-1666214282417-3a8549e9c8f5?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
