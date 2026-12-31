<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\FaqFeedback;
use App\Models\InstitutionProfile;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicController extends Controller
{
    /**
     * Data bersama untuk header, footer, kategori, dan statistik FAQ.
     *
     * @return array<string, mixed>
     */
    private function sharedData(): array
    {
        $categories = FaqCategory::active()->withCount(['publishedFaqs as published_count'])->get();

        return [
            'profile' => InstitutionProfile::first(),
            'categories' => $categories,
            'totalPublishedFaqs' => (int) $categories->sum('published_count'),
        ];
    }

    public function home(): View
    {
        $shared = $this->sharedData();
        $news = News::published()->get();
        $featuredNews = $news->firstWhere('is_featured') ?? $news->first();

        return view('public.home', array_merge($shared, [
            'featuredNews' => $featuredNews,
            'otherNews' => $news->where('id', '!=', $featuredNews?->id)->take(3)->values(),
            'programs' => StudyProgram::active()->take(4)->get(),
            'totalPrograms' => StudyProgram::active()->count(),
            'facilities' => Facility::orderBy('sort_order')->get(),
            'faqs' => Faq::published()->with('category')->ordered()->get(),
        ]));
    }

    public function helpCenter(Request $request): View
    {
        $shared = $this->sharedData();
        $query = trim((string) $request->query('q', ''));
        $categorySlug = (string) $request->query('kategori', 'all');

        $faqs = Faq::published()->with('category')->ordered()->get();

        if ($categorySlug !== 'all') {
            $faqs = $faqs->filter(fn (Faq $faq) => $faq->category?->slug === $categorySlug)->values();
        }

        if ($query !== '') {
            $needle = Str::lower($query);
            $faqs = $faqs->filter(function (Faq $faq) use ($needle): bool {
                return Str::contains(Str::lower($faq->question.' '.$faq->answer.' '.($faq->category?->name ?? '')), $needle);
            })->values();
        }

        return view('public.help-center', array_merge($shared, [
            'faqs' => $faqs,
            'query' => $query,
            'categorySlug' => $categorySlug,
        ]));
    }

    public function programs(): View
    {
        return view('public.programs', array_merge($this->sharedData(), [
            'programs' => StudyProgram::active()->get(),
        ]));
    }

    public function programDetail(StudyProgram $program): View
    {
        abort_unless($program->is_active, 404);

        return view('public.program-detail', array_merge($this->sharedData(), [
            'program' => $program,
            'otherPrograms' => StudyProgram::active()->where('id', '!=', $program->id)->take(3)->get(),
        ]));
    }

    public function newsIndex(Request $request): View
    {
        $category = (string) $request->query('kategori', 'all');
        $query = trim((string) $request->query('q', ''));

        $items = News::published()->get();

        if ($category !== 'all') {
            $items = $items->where('category', $category)->values();
        }

        if ($query !== '') {
            $needle = Str::lower($query);
            $items = $items->filter(fn (News $item) => Str::contains(Str::lower($item->title.' '.$item->excerpt.' '.$item->category), $needle))->values();
        }

        return view('public.news', array_merge($this->sharedData(), [
            'items' => $items,
            'categories' => News::published()->distinct()->pluck('category')->sort()->values(),
            'selectedCategory' => $category,
            'query' => $query,
        ]));
    }

    public function newsDetail(News $news): View
    {
        abort_unless($news->is_published, 404);

        return view('public.news-detail', array_merge($this->sharedData(), [
            'news' => $news,
            'related' => News::published()->where('id', '!=', $news->id)->take(3)->get(),
        ]));
    }

    public function lms(): View
    {
        return view('public.lms', $this->sharedData());
    }

    public function profile(): View
    {
        return view('public.profile', array_merge($this->sharedData(), [
            'facilities' => Facility::orderBy('sort_order')->get(),
        ]));
    }

    public function faqFeedback(Faq $faq, Request $request): JsonResponse|RedirectResponse
    {
        abort_unless($faq->status === 'published', 404);

        $validated = $request->validate([
            'vote' => ['required', 'in:yes,no'],
        ]);

        $token = $request->session()->get('visitor_token');
        if (! $token) {
            $token = (string) Str::uuid();
            $request->session()->put('visitor_token', $token);
        }

        $newVote = $validated['vote'];

        DB::transaction(function () use ($faq, $token, $newVote): void {
            $existing = FaqFeedback::where('faq_id', $faq->id)->where('visitor_token', $token)->first();

            if ($existing) {
                if ($existing->vote === $newVote) {
                    return;
                }

                if ($existing->vote === 'yes') {
                    $faq->decrement('helpful_yes');
                } else {
                    $faq->decrement('helpful_no');
                }

                $existing->update(['vote' => $newVote]);
            } else {
                FaqFeedback::create([
                    'faq_id' => $faq->id,
                    'vote' => $newVote,
                    'visitor_token' => $token,
                ]);
            }

            if ($newVote === 'yes') {
                $faq->increment('helpful_yes');
            } else {
                $faq->increment('helpful_no');
            }
        });

        $faq->refresh();

        if ($request->expectsJson()) {
            return response()->json([
                'vote' => $newVote,
                'helpful_yes' => $faq->helpful_yes,
                'helpful_no' => $faq->helpful_no,
            ]);
        }

        return back()->with('success', 'Terima kasih atas umpan balik Anda.');
    }
}
