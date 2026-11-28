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

        return back()->with('success', 'Thanks! Nourishspan will follow up within one business day.');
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
            'medical-nutrition-therapy' => [
                'title' => 'Medical Nutrition Therapy',
                'summary' => 'RD visits for diabetes, lipids, kidney, and other clinical nutrition needs.',
                'body' => 'MNT notes capture goals, barriers, and education so follow-ups are not starting from zero.',
                'image' => 'https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=1600&q=80',
            ],
            'sports-nutrition' => [
                'title' => 'Sports Nutrition',
                'summary' => 'Fueling plans for training blocks and race weeks.',
                'body' => 'We align carbs, protein, and timing with your calendar — not a generic macro sheet.',
                'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1600&q=80',
            ],
            'gi-aware-coaching' => [
                'title' => 'GI-Aware Coaching',
                'summary' => 'Symptom-aware meal patterns with RD guidance.',
                'body' => 'GI coaching documents trigger patterns and reintroductions carefully.',
                'image' => 'https://images.unsplash.com/photo-1498837167922-ddd27525d352?auto=format&fit=crop&w=1600&q=80',
            ],
            'weight-inclusive-counseling' => [
                'title' => 'Weight-Inclusive Counseling',
                'summary' => 'Behavior-focused nutrition without weight shame.',
                'body' => 'Sessions emphasize habits, hunger cues, and sustainable grocery routines.',
                'image' => 'https://images.unsplash.com/photo-1466637574441-749b8f2b7d3e?auto=format&fit=crop&w=1600&q=80',
            ],
            'corporate-workshop' => [
                'title' => 'Corporate Workshop',
                'summary' => 'Team nutrition sessions for Seattle workplaces.',
                'body' => 'Workshops include handouts and optional follow-up office hours.',
                'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=1600&q=80',
            ],
            'telehealth-follow-up' => [
                'title' => 'Telehealth Follow-Up',
                'summary' => 'WA telehealth check-ins between in-person visits.',
                'body' => 'Telehealth keeps plans alive when commuting across Puget Sound is hard.',
                'image' => 'https://images.unsplash.com/photo-1493770348161-369560ae357d?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
