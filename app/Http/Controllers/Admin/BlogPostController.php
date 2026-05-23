<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Services\Admin\BlogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    public function __construct(
        protected BlogService $blogService
    ) {}

    public function index(Request $request): View
    {
        $posts = $this->blogService->getPosts(
            $request->only(['status', 'blog_category_id', 'search', 'is_featured']),
            15
        );
        $stats = $this->blogService->getStatistics();
        $categories = $this->blogService->getFormData()['categories'];

        return view('admin.blog.index', compact('posts', 'stats', 'categories'));
    }

    public function create(): View
    {
        $formData = $this->blogService->getFormData();

        return view('admin.blog.create', $formData);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateBlogPost($request);
        $this->applyBlogImageUploads($request, $validated);
        $validated['admin_id'] = auth()->id();
        $post = $this->blogService->createPost($validated);

        return redirect()->route('admin.content.blog-posts.show', $post)
            ->with('success', __('Blog post created.'));
    }

    public function show(BlogPost $blogPost): View
    {
        $blogPost->load(['admin', 'category']);

        return view('admin.blog.show', compact('blogPost'));
    }

    public function edit(BlogPost $blogPost): View
    {
        $blogPost->loadMissing([
            'simpleCoupons:id',
            'categories:id,label',
            'tags:id,name',
            'shops:id,label,address',
        ]);
        $formData = $this->blogService->getFormData();

        return view('admin.blog.edit', array_merge($formData, ['blogPost' => $blogPost]));
    }

    public function update(Request $request, BlogPost $blogPost): RedirectResponse
    {
        $validated = $this->validateBlogPost($request, $blogPost);
        $this->applyBlogImageUploads($request, $validated, $blogPost);
        $this->blogService->updatePost($blogPost, $validated);

        return redirect()->route('admin.content.blog-posts.show', $blogPost)
            ->with('success', __('Blog post updated.'));
    }

    public function destroy(BlogPost $blogPost): RedirectResponse
    {
        $this->blogService->deletePost($blogPost);

        return redirect()->route('admin.content.blog-posts.index')
            ->with('success', __('Blog post deleted.'));
    }

    public function toggleStatus(BlogPost $blogPost): RedirectResponse
    {
        $newStatus = $blogPost->status === 'published' ? 'draft' : 'published';
        $this->blogService->updatePost($blogPost, ['status' => $newStatus]);
        if ($newStatus === 'published') {
            $this->blogService->publish($blogPost);
        } else {
            $this->blogService->unpublish($blogPost);
        }

        return redirect()->back()->with('success', $newStatus === 'published' ? __('Published.') : __('Unpublished.'));
    }

    public function publish(BlogPost $blogPost): RedirectResponse
    {
        $this->blogService->publish($blogPost);

        return redirect()->back()->with('success', __('Published.'));
    }

    public function unpublish(BlogPost $blogPost): RedirectResponse
    {
        $this->blogService->unpublish($blogPost);

        return redirect()->back()->with('success', __('Unpublished.'));
    }

    public function duplicate(BlogPost $blogPost): RedirectResponse
    {
        $new = $this->blogService->duplicate($blogPost);

        return redirect()->route('admin.content.blog-posts.edit', $new)
            ->with('success', __('Post duplicated.'));
    }

    /**
     * Store form data in session and redirect to preview (create form).
     * Form POST in new tab → redirect in same tab so session is available.
     */
    public function storePreview(Request $request): JsonResponse|RedirectResponse
    {
        $data = $this->previewPayloadFromRequest($request);

        session()->put('blog_preview', $data);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'redirect' => route('admin.content.blog-posts.preview'),
            ]);
        }

        return redirect()->route('admin.content.blog-posts.preview');
    }

    /**
     * Store merged form + post data in session and redirect to preview (edit form).
     */
    public function storePreviewEdit(Request $request, BlogPost $blogPost): JsonResponse|RedirectResponse
    {
        $data = $this->previewPayloadFromRequest($request, $blogPost);

        session()->put('blog_preview', $data);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'redirect' => route('admin.content.blog-posts.preview'),
            ]);
        }

        return redirect()->route('admin.content.blog-posts.preview');
    }

    /**
     * Show the preview page from session data.
     */
    public function showPreview(): View|RedirectResponse
    {
        $data = session()->get('blog_preview');

        if (! $data || ! is_array($data)) {
            return redirect()->route('admin.content.blog-posts.index')
                ->with('info', __('No preview data. Use Preview from the create or edit form.'));
        }

        session()->forget('blog_preview');

        $categoryName = null;
        if (! empty($data['blog_category_id'])) {
            $cat = BlogCategory::find($data['blog_category_id']);
            $data['category_name'] = $cat ? $cat->name_en : null;
        }

        return view('admin.blog.preview', ['preview' => $data]);
    }

    /**
     * Build preview payload from request (and optional existing post).
     *
     * @return array<string, mixed>
     */
    private function previewPayloadFromRequest(Request $request, ?BlogPost $blogPost = null): array
    {
        $title = $request->input('title', '');
        $slug = $request->input('slug', '');
        $excerpt = $request->input('excerpt', '');
        $content = $request->input('content', '');
        $imageUrl = $request->input('image_url', '');
        $featuredImageUrl = $request->input('featured_image_url', '');
        $blogCategoryId = $request->input('blog_category_id');
        $status = $request->input('status', 'draft');
        $isFeatured = $request->boolean('is_featured', false);
        $metaTitle = $request->input('meta_title', '');
        $metaDescription = $request->input('meta_description', '');

        if ($blogPost) {
            $imageUrl = $imageUrl ?: $blogPost->image_url;
            $featuredImageUrl = $featuredImageUrl ?: $blogPost->featured_image_url;
        }

        return [
            'title' => $title,
            'slug' => $slug,
            'excerpt' => $excerpt,
            'content' => $content,
            'image_url' => $imageUrl,
            'featured_image_url' => $featuredImageUrl,
            'blog_category_id' => $blogCategoryId,
            'status' => $status,
            'is_featured' => $isFeatured,
            'is_sponsored' => $request->boolean('is_sponsored', false),
            'show_promotion' => $request->boolean('show_promotion', true),
            'promo_highlights' => $this->blogService->normalizePromoHighlights($request->input('promo_highlights')),
            'meta_title' => $metaTitle,
            'meta_description' => $metaDescription,
            'published_at' => $blogPost?->published_at?->format('Y-m-d H:i') ?? now()->format('Y-m-d H:i'),
        ];
    }

    /**
     * Live check slug uniqueness (for create/edit forms).
     */
    public function checkSlug(Request $request): JsonResponse
    {
        $slug = Str::slug(trim((string) $request->input('slug', '')));
        $excludeId = $request->input('exclude_id');

        if ($slug === '') {
            return response()->json(['available' => true, 'message' => __('Slug will be auto-generated from title if left empty.')]);
        }

        $query = BlogPost::where('slug', $slug);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        $exists = $query->exists();

        return response()->json([
            'available' => ! $exists,
            'slug' => $slug,
            'message' => $exists ? __('This slug is already in use.') : __('Slug is available.'),
        ]);
    }

    /**
     * Validate single-language form and map to DB fields (both _en and _tc).
     *
     * @return array<string, mixed>
     */
    private function validateBlogPost(Request $request, ?BlogPost $blogPost = null): array
    {
        $slugRules = ['nullable', 'string', 'max:255'];
        $slugRules[] = $blogPost
            ? Rule::unique('blog_posts', 'slug')->ignore($blogPost->id)
            : 'unique:blog_posts,slug';

        $rules = [
            'title' => 'required|string|max:255',
            'slug' => $slugRules,
            'excerpt' => 'nullable|string|max:1000',
            'content' => 'nullable|string',
            'image_url' => 'nullable|string|max:500',
            'featured_image_url' => 'nullable|string|max:500',
            'card_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'blog_category_id' => 'nullable|exists:blog_categories,id',
            'status' => 'nullable|in:draft,published,archived',
            'is_featured' => 'boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_image' => 'nullable|string|max:500',
            'coupon_ids' => 'nullable|array',
            'coupon_ids.*' => 'integer|exists:simple_coupons,id',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'integer|exists:categories,id',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'integer|exists:tags,id',
            'shop_ids' => 'nullable|array',
            'shop_ids.*' => 'integer|exists:shops,id',
            'primary_category_id' => 'nullable|integer|exists:categories,id',
            'primary_shop_id' => 'nullable|integer|exists:shops,id',
            'primary_simple_coupon_id' => 'nullable|integer|exists:simple_coupons,id',
            'promo_highlights' => 'nullable|array|max:2',
            'promo_highlights.*' => 'nullable|string|max:120',
            'is_sponsored' => 'boolean',
            'show_promotion' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ];

        $validated = $request->validate($rules);
        $validated['is_featured'] = $request->boolean('is_featured', false);
        $validated['is_sponsored'] = $request->boolean('is_sponsored', false);
        $validated['show_promotion'] = $request->boolean('show_promotion', true);
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['promo_highlights'] = $this->blogService->normalizePromoHighlights($validated['promo_highlights'] ?? null);
        $validated['primary_category_id'] = $validated['primary_category_id'] ?? null;
        $validated['primary_shop_id'] = $validated['primary_shop_id'] ?? null;
        $validated['primary_simple_coupon_id'] = $validated['primary_simple_coupon_id'] ?? null;
        $validated['status'] = $validated['status'] ?? 'draft';
        // Map single-language UI fields to both _en and _tc (database design unchanged)
        $title = $validated['title'] ?? '';
        $excerpt = $validated['excerpt'] ?? null;
        $content = $validated['content'] ?? null;
        $metaTitle = $validated['meta_title'] ?? null;
        $metaDesc = $validated['meta_description'] ?? null;

        $validated['title_en'] = $title;
        $validated['title_tc'] = $title;
        $validated['excerpt_en'] = $excerpt;
        $validated['excerpt_tc'] = $excerpt;
        $validated['content_en'] = $content;
        $validated['content_tc'] = $content;
        $validated['meta_title_en'] = $metaTitle;
        $validated['meta_title_tc'] = $metaTitle;
        $validated['meta_description_en'] = $metaDesc;
        $validated['meta_description_tc'] = $metaDesc;

        unset($validated['title'], $validated['excerpt'], $validated['content'], $validated['meta_title'], $validated['meta_description']);

        return $validated;
    }

    /**
     * Handle card_image and featured_image file uploads: store to public disk and set URL.
     * If no new file, keep request image_url/featured_image_url (e.g. empty string to clear on edit).
     *
     * @param  array<string, mixed>  $validated
     */
    private function applyBlogImageUploads(Request $request, array &$validated, ?BlogPost $blogPost = null): void
    {
        if ($request->hasFile('card_image') && $request->file('card_image')->isValid()) {
            $file = $request->file('card_image');
            if ($blogPost && $blogPost->image_url) {
                $oldPath = preg_replace('#^.*/storage/#', '', $blogPost->image_url);
                if ($oldPath !== $blogPost->image_url && Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
            $path = $file->store('blog/card', 'public');
            $validated['image_url'] = asset('storage/'.$path);
        } elseif ($blogPost !== null && $request->has('image_url')) {
            $validated['image_url'] = $request->input('image_url') ?: null;
        } elseif ($blogPost === null) {
            $validated['image_url'] = $validated['image_url'] ?? null;
        }

        if ($request->hasFile('featured_image') && $request->file('featured_image')->isValid()) {
            $file = $request->file('featured_image');
            if ($blogPost && $blogPost->featured_image_url) {
                $oldPath = preg_replace('#^.*/storage/#', '', $blogPost->featured_image_url);
                if ($oldPath !== $blogPost->featured_image_url && Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
            $path = $file->store('blog/hero', 'public');
            $validated['featured_image_url'] = asset('storage/'.$path);
        } elseif ($blogPost !== null && $request->has('featured_image_url')) {
            $validated['featured_image_url'] = $request->input('featured_image_url') ?: null;
        } elseif ($blogPost === null) {
            $validated['featured_image_url'] = $validated['featured_image_url'] ?? null;
        }

        unset($validated['card_image'], $validated['featured_image']);
    }
}
