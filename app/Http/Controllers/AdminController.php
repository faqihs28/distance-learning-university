<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\FaqFeedback;
use App\Models\InstitutionProfile;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');
        $categoryId = (string) $request->query('kategori', 'all');
        $tab = $request->query('tab', 'faqs') === 'kategori' ? 'kategori' : 'faqs';

        $faqs = Faq::with('category')->orderBy('sort_order')->orderByDesc('id')->get();

        if ($search !== '') {
            $needle = mb_strtolower($search);
            $faqs = $faqs->filter(fn (Faq $faq) => mb_str_contains(mb_strtolower($faq->question.' '.$faq->answer), $needle))->values();
        }

        if (in_array($status, ['draft', 'published'], true)) {
            $faqs = $faqs->where('status', $status)->values();
        }

        if ($categoryId !== 'all' && ctype_digit($categoryId)) {
            $faqs = $faqs->where('faq_category_id', (int) $categoryId)->values();
        }

        $categories = FaqCategory::withCount('faqs')->orderBy('sort_order')->orderBy('name')->get();

        return view('admin.dashboard', [
            'faqs' => $faqs,
            'categories' => $categories,
            'allCategories' => FaqCategory::orderBy('sort_order')->get(),
            'metrics' => [
                'total' => Faq::count(),
                'published' => Faq::where('status', 'published')->count(),
                'draft' => Faq::where('status', 'draft')->count(),
                'categories' => FaqCategory::where('is_active', true)->count(),
                'news' => News::count(),
                'feedback' => FaqFeedback::count(),
            ],
            'recentFeedback' => FaqFeedback::with('faq')->latest()->take(10)->get(),
            'filters' => ['q' => $search, 'status' => $status, 'kategori' => $categoryId, 'tab' => $tab],
        ]);
    }

    public function storeFaq(Request $request): RedirectResponse
    {
        $data = $this->validateFaq($request);
        $data['sort_order'] ??= (int) Faq::max('sort_order') + 1;

        Faq::create($data);

        return redirect()->route('admin.dashboard', ['tab' => 'faqs'])->with('success', 'Artikel FAQ berhasil ditambahkan.');
    }

    public function updateFaq(Request $request, Faq $faq): RedirectResponse
    {
        $faq->update($this->validateFaq($request));

        return redirect()->route('admin.dashboard', ['tab' => 'faqs'])->with('success', 'Artikel FAQ berhasil diperbarui.');
    }

    public function destroyFaq(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'faqs'])->with('success', 'Artikel FAQ berhasil dihapus.');
    }

    public function publishFaq(Faq $faq): RedirectResponse
    {
        $faq->update(['status' => 'published']);

        return redirect()->route('admin.dashboard', ['tab' => 'faqs'])->with('success', 'Artikel FAQ berhasil diterbitkan.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $this->validateCategory($request);
        $data['slug'] ??= Str::slug($data['name']);
        $data['sort_order'] ??= (int) FaqCategory::max('sort_order') + 1;

        FaqCategory::create($data);

        return redirect()->route('admin.dashboard', ['tab' => 'kategori'])->with('success', 'Kategori FAQ berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, FaqCategory $category): RedirectResponse
    {
        $data = $this->validateCategory($request, $category);
        $category->update($data);

        return redirect()->route('admin.dashboard', ['tab' => 'kategori'])->with('success', 'Kategori FAQ berhasil diperbarui.');
    }

    public function destroyCategory(FaqCategory $category): RedirectResponse
    {
        $count = $category->faqs()->count();
        $category->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'kategori'])
            ->with('success', "Kategori berhasil dihapus beserta {$count} artikel FAQ di dalamnya.");
    }

    public function news(): View
    {
        return view('admin.news', [
            'items' => News::orderByDesc('published_at')->orderByDesc('id')->get(),
        ]);
    }

    public function storeNews(Request $request): RedirectResponse
    {
        $data = $this->validateNews($request);
        $data['published_at'] ??= now();
        $data['is_published'] = $request->boolean('is_published', true);
        $data['is_featured'] = $request->boolean('is_featured');

        News::create($data);

        return redirect()->route('admin.news')->with('success', 'Berita / pengumuman berhasil ditambahkan.');
    }

    public function updateNews(Request $request, News $news): RedirectResponse
    {
        $data = $this->validateNews($request, $news);
        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');

        $news->update($data);

        return redirect()->route('admin.news')->with('success', 'Berita / pengumuman berhasil diperbarui.');
    }

    public function destroyNews(News $news): RedirectResponse
    {
        $news->delete();

        return redirect()->route('admin.news')->with('success', 'Berita / pengumuman berhasil dihapus.');
    }

    public function feedback(): View
    {
        return view('admin.feedback', [
            'feedback' => FaqFeedback::with('faq.category')->latest()->get(),
            'faqs' => Faq::with('category')->orderBy('question')->get(),
            'yesCount' => FaqFeedback::where('vote', 'yes')->count(),
            'noCount' => FaqFeedback::where('vote', 'no')->count(),
        ]);
    }

    public function storeFeedback(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'faq_id' => ['required', 'exists:faqs,id'],
            'vote' => ['required', 'in:yes,no'],
        ]);

        $token = 'admin-'.auth()->id().'-'.$validated['faq_id'];
        $existing = FaqFeedback::where('faq_id', $validated['faq_id'])->where('visitor_token', $token)->first();

        if ($existing) {
            if ($existing->vote !== $validated['vote']) {
                $faq = Faq::findOrFail($validated['faq_id']);
                if ($existing->vote === 'yes') {
                    $faq->decrement('helpful_yes');
                } else {
                    $faq->decrement('helpful_no');
                }
                $existing->update(['vote' => $validated['vote']]);
                if ($validated['vote'] === 'yes') {
                    $faq->increment('helpful_yes');
                } else {
                    $faq->increment('helpful_no');
                }
            }
        } else {
            FaqFeedback::create([
                'faq_id' => $validated['faq_id'],
                'vote' => $validated['vote'],
                'visitor_token' => $token,
            ]);
            $faq = Faq::findOrFail($validated['faq_id']);
            if ($validated['vote'] === 'yes') {
                $faq->increment('helpful_yes');
            } else {
                $faq->increment('helpful_no');
            }
        }

        return redirect()->route('admin.feedback')->with('success', 'Umpan balik berhasil dicatat.');
    }

    public function destroyFeedback(FaqFeedback $feedback): RedirectResponse
    {
        $faq = $feedback->faq;
        if ($faq) {
            if ($feedback->vote === 'yes' && $faq->helpful_yes > 0) {
                $faq->decrement('helpful_yes');
            } elseif ($feedback->vote === 'no' && $faq->helpful_no > 0) {
                $faq->decrement('helpful_no');
            }
        }
        $feedback->delete();

        return redirect()->route('admin.feedback')->with('success', 'Umpan balik berhasil dihapus.');
    }

    public function profile(): View
    {
        return view('admin.profile', [
            'profile' => InstitutionProfile::first(),
            'facilities' => Facility::orderBy('sort_order')->get(),
            'programs' => StudyProgram::orderBy('sort_order')->get(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'tagline' => ['required', 'string', 'max:255'],
            'rector_name' => ['required', 'string', 'max:255'],
            'rector_title' => ['required', 'string', 'max:255'],
            'rector_quote' => ['required', 'string'],
            'vision_title' => ['required', 'string', 'max:255'],
            'vision_text' => ['required', 'string'],
            'mission_items' => ['required', 'array'],
            'mission_items.*' => ['required', 'string'],
            'address' => ['required', 'string'],
            'email' => ['required', 'email'],
            'phone' => ['required', 'string'],
            'whatsapp' => ['required', 'string'],
            'hours_weekday' => ['required', 'string'],
            'hours_saturday' => ['required', 'string'],
            'accreditation' => ['required', 'string'],
        ]);

        $profile = InstitutionProfile::first();
        if ($profile) {
            $profile->update($validated);
        } else {
            InstitutionProfile::create($validated);
        }

        return redirect()->route('admin.profile')->with('success', 'Profil institusi berhasil diperbarui.');
    }

    public function storeFacility(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'icon' => ['required', 'string', 'max:100'],
        ]);
        $validated['sort_order'] = (int) Facility::max('sort_order') + 1;

        Facility::create($validated);

        return redirect()->route('admin.profile')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function destroyFacility(Facility $facility): RedirectResponse
    {
        $facility->delete();

        return redirect()->route('admin.profile')->with('success', 'Fasilitas berhasil dihapus.');
    }

    public function storeProgram(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:study_programs,code'],
            'name' => ['required', 'string', 'max:255'],
            'degree' => ['required', 'string', 'max:30'],
            'accreditation' => ['required', 'string', 'max:60'],
            'sks' => ['required', 'string', 'max:20'],
            'description' => ['required', 'string'],
            'curriculum' => ['nullable', 'string'],
        ]);
        $validated['slug'] = Str::slug($validated['name']);
        $validated['sort_order'] = (int) StudyProgram::max('sort_order') + 1;

        StudyProgram::create($validated);

        return redirect()->route('admin.profile')->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function destroyProgram(StudyProgram $program): RedirectResponse
    {
        $program->delete();

        return redirect()->route('admin.profile')->with('success', 'Program studi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateFaq(Request $request): array
    {
        return $request->validate([
            'faq_category_id' => ['required', 'exists:faq_categories,id'],
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [
            'faq_category_id.required' => 'Kategori wajib dipilih.',
            'question.required' => 'Pertanyaan wajib diisi.',
            'answer.required' => 'Jawaban wajib diisi.',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateCategory(Request $request, ?FaqCategory $category = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('faq_categories', 'name')->ignore($category?->id)],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('faq_categories', 'slug')->ignore($category?->id)],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah digunakan.',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateNews(Request $request, ?News $news = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::unique('news', 'title')->ignore($news?->id)],
            'category' => ['required', 'string', 'max:100'],
            'excerpt' => ['required', 'string'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
            'published_at' => ['nullable', 'date'],
        ], [
            'title.required' => 'Judul berita wajib diisi.',
            'excerpt.required' => 'Ringkasan wajib diisi.',
            'body.required' => 'Isi berita wajib diisi.',
        ]);
    }
}
