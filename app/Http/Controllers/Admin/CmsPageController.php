<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsPage;
use App\Models\CmsPageBlock;
use App\Models\CmsTemplate;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CmsPageController extends Controller
{
    protected ActivityLogService $activityLogService;

    public function __construct(ActivityLogService $activityLogService)
    {
        $this->activityLogService = $activityLogService;
    }

    public function index(Request $request)
    {
        $query = CmsPage::with(['author', 'template']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Template filter
        if ($request->has('template_id') && $request->template_id) {
            $query->where('template_id', $request->template_id);
        }

        $pages = $query->orderByDesc('created_at')->paginate(20);

        // Log activity
        if (Auth::check()) {
            $filters = $request->only(['search', 'status', 'template_id']);
            $this->activityLogService->logAction(
                Auth::user(),
                'viewed',
                'Viewed CMS pages list',
                null,
                ['filters' => $filters, 'total' => $pages->total()],
                $request
            );
        }

        // Return JSON for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'pages' => $pages,
                'templates' => CmsTemplate::orderBy('name')->get(),
            ]);
        }

        // Get templates for filter dropdown
        $templates = CmsTemplate::orderBy('name')->get();

        return view('admin.cms.pages.index', compact('pages', 'templates'));
    }

    public function create(Request $request)
    {
        $templates = CmsTemplate::orderBy('name')->get();

        // Return JSON for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'templates' => $templates,
            ]);
        }

        return view('admin.cms.pages.create', compact('templates'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:cms_pages,slug',
            'template_id' => 'nullable|exists:cms_templates,id',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'published_at' => 'nullable|date',
        ]);

        $slug = $validated['slug'] ?? Str::slug($validated['title']);
        if (CmsPage::where('slug', $slug)->exists()) {
            $slug = Str::slug($validated['title'].'-'.Str::random(6));
        }

        // Determine status based on published_at
        $status = 'draft';
        $publishedAt = null;

        if (! empty($validated['published_at'])) {
            $publishedAt = Carbon::parse($validated['published_at']);
            $now = Carbon::now();

            // If published_at is in the past or now, publish immediately
            if ($publishedAt <= $now) {
                $status = 'published';
            }
            // If published_at is in the future, keep as draft but save the date
        }

        $page = CmsPage::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'author_id' => Auth::id(),
            'template_id' => $validated['template_id'] ?? null,
            'status' => $status,
            'seo_title' => $validated['seo_title'] ?? null,
            'seo_description' => $validated['seo_description'] ?? null,
            'published_at' => $publishedAt,
        ]);

        // Copy blocks from template to page (only if template is selected)
        if (! empty($validated['template_id'])) {
            $template = CmsTemplate::with('blocks')->find($validated['template_id']);
            if ($template && $template->blocks->isNotEmpty()) {
                foreach ($template->blocks as $templateBlock) {
                    $page->blocks()->create([
                        'block_type' => $templateBlock->block_type,
                        'content' => $templateBlock->content,
                        'order' => $templateBlock->order,
                        'width' => $templateBlock->width ?? 'full',
                    ]);
                }
            }
        }

        $page->load(['author', 'template', 'blocks']);

        // Log activity
        if (Auth::check()) {
            $this->activityLogService->logCreated(Auth::user(), $page, $request);
        }

        // Return JSON for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Page created successfully.',
                'page' => $page,
            ]);
        }

        return redirect()->route('admin.cms.pages.builder', $page)->with('success', 'Page created.');
    }

    public function edit(CmsPage $page, Request $request)
    {
        $templates = CmsTemplate::orderBy('name')->get();
        $page->load(['author', 'template']);

        // Log activity
        if (Auth::check()) {
            $this->activityLogService->logViewed(Auth::user(), $page, $request);
        }

        // Return JSON for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'page' => $page,
                'templates' => $templates,
            ]);
        }

        return view('admin.cms.pages.edit', compact('page', 'templates'));
    }

    public function update(Request $request, CmsPage $page)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:cms_pages,slug,'.$page->id,
            'template_id' => 'nullable|exists:cms_templates,id',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'status' => 'required|in:draft,published,archived',
            'custom_css' => 'nullable|string',
            'body_bg_color' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'card_bg_color' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'published_at' => 'nullable|date',
        ]);

        // Handle published_at and status logic
        if (isset($validated['published_at'])) {
            if ($validated['published_at'] === null || $validated['published_at'] === '') {
                // Clear published_at if empty
                $validated['published_at'] = null;
            } else {
                $publishedAt = Carbon::parse($validated['published_at']);
                $now = Carbon::now();

                // If published_at is in the past or now, and status is draft, auto-publish
                if ($publishedAt <= $now && $validated['status'] === 'draft') {
                    $validated['status'] = 'published';
                }
                // If published_at is in the future, keep status as is but set published_at
                // The scheduled task will publish it later
            }
        }

        $originalData = $page->toArray();
        $page->update($validated);
        $page->load(['author', 'template']);

        // Log activity
        if (Auth::check()) {
            $this->activityLogService->logUpdated(Auth::user(), $page, $originalData, $request);
        }

        // Return JSON for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Page updated successfully.',
                'page' => $page,
            ]);
        }

        return redirect()->route('admin.cms.pages.builder', $page)->with('success', 'Page updated.');
    }

    public function destroy(CmsPage $page, Request $request)
    {
        $pageTitle = $page->title;

        // Log activity before deletion
        if (Auth::check()) {
            $this->activityLogService->logDeleted(Auth::user(), $page, $request);
        }

        $page->delete();

        // Return JSON for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Page deleted successfully.',
            ]);
        }

        return redirect()->route('admin.cms.pages.index')->with('success', 'Page deleted.');
    }

    public function builder(CmsPage $page)
    {
        $page->load(['template', 'blocks']);
        $templates = CmsTemplate::orderBy('name')->get();

        // Log activity
        if (Auth::check()) {
            $this->activityLogService->logViewed(Auth::user(), $page, request());
        }

        return view('admin.cms.pages.builder', compact('page', 'templates'));
    }

    public function storeBlock(Request $request, CmsPage $page)
    {
        $validated = $request->validate([
            'block_type' => 'required|string|max:255',
            'content' => 'nullable', // JSON from UI
            'width' => 'nullable|in:full,two-thirds,half,third,quarter',
        ]);

        // Validate hero_section content if block_type is hero_section
        if ($validated['block_type'] === 'hero_section') {
            $content = $this->normalizeContent($validated['content'] ?? null);
            $this->validateHeroSectionContent($content);
        }

        $maxOrder = (int) $page->blocks()->max('order');

        $block = $page->blocks()->create([
            'block_type' => $validated['block_type'],
            'content' => $this->normalizeContent($validated['content'] ?? null),
            'order' => $maxOrder + 1,
            'width' => $validated['width'] ?? 'full',
        ]);

        // Log activity
        if (Auth::check()) {
            $this->activityLogService->logAction(
                Auth::user(),
                'created',
                "Added block '{$validated['block_type']}' to page '{$page->title}'",
                $page,
                ['block_type' => $validated['block_type'], 'block_id' => $block->id],
                $request
            );
        }

        return redirect()->route('admin.cms.pages.builder', $page)->with('success', 'Block added.');
    }

    public function updateBlock(Request $request, CmsPage $page, CmsPageBlock $block)
    {
        abort_unless($block->page_id === $page->id, 404);

        $validated = $request->validate([
            'block_type' => 'required|string|max:255',
            'content' => 'nullable',
            'width' => 'nullable|in:full,two-thirds,half,third,quarter',
        ]);

        // Validate hero_section content if block_type is hero_section
        if ($validated['block_type'] === 'hero_section') {
            $content = $this->normalizeContent($validated['content'] ?? null);
            $this->validateHeroSectionContent($content);
        }

        $block->update([
            'block_type' => $validated['block_type'],
            'content' => $this->normalizeContent($validated['content'] ?? null),
            'width' => $validated['width'] ?? $block->width,
        ]);

        // Log activity
        if (Auth::check()) {
            $this->activityLogService->logAction(
                Auth::user(),
                'updated',
                "Updated block '{$validated['block_type']}' in page '{$page->title}'",
                $page,
                ['block_type' => $validated['block_type'], 'block_id' => $block->id],
                $request
            );
        }

        return redirect()->route('admin.cms.pages.builder', $page)->with('success', 'Block updated.');
    }

    public function destroyBlock(CmsPage $page, CmsPageBlock $block)
    {
        abort_unless($block->page_id === $page->id, 404);

        $blockType = $block->block_type;

        // Log activity before deletion
        if (Auth::check()) {
            $this->activityLogService->logAction(
                Auth::user(),
                'deleted',
                "Deleted block '{$blockType}' from page '{$page->title}'",
                $page,
                ['block_type' => $blockType, 'block_id' => $block->id],
                request()
            );
        }

        $block->delete();

        return redirect()->route('admin.cms.pages.builder', $page)->with('success', 'Block deleted.');
    }

    public function reorderBlocks(Request $request, CmsPage $page)
    {
        $data = $request->validate([
            'orders' => 'required|array', // [block_id => order]
        ]);

        DB::transaction(function () use ($data, $page) {
            foreach ($data['orders'] as $blockId => $order) {
                CmsPageBlock::where('page_id', $page->id)->where('id', $blockId)->update(['order' => (int) $order]);
            }
        });

        // Log activity
        if (Auth::check()) {
            $this->activityLogService->logAction(
                Auth::user(),
                'updated',
                "Reordered blocks in page '{$page->title}'",
                $page,
                ['blocks_count' => count($data['orders'])],
                request()
            );
        }

        return back()->with('success', 'Blocks reordered.');
    }

    public function updateBlockNote(Request $request, CmsPage $page, CmsPageBlock $block)
    {
        abort_unless($block->page_id === $page->id, 404);

        $validated = $request->validate([
            'note' => 'nullable|string|max:1000',
        ]);

        $oldNote = $block->note;
        $block->update([
            'note' => $validated['note'] ?? null,
        ]);

        // Log activity
        if (Auth::check()) {
            $this->activityLogService->logAction(
                Auth::user(),
                'updated',
                "Updated note for block '{$block->block_type}' in page '{$page->title}'",
                $page,
                ['block_id' => $block->id, 'block_type' => $block->block_type, 'old_note' => $oldNote, 'new_note' => $block->note],
                $request
            );
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Block note updated successfully.',
                'note' => $block->note,
            ]);
        }

        return back()->with('success', 'Block note updated.');
    }

    public function updateBlockVisibilityRules(Request $request, CmsPage $page, CmsPageBlock $block)
    {
        abort_unless($block->page_id === $page->id, 404);

        $validated = $request->validate([
            'enabled' => 'nullable|boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $oldVisibilityRules = $block->visibility_rules;
        $visibilityRules = [];
        if ($validated['enabled'] ?? false) {
            $visibilityRules = [
                'enabled' => true,
                'start_date' => $validated['start_date'] ?? null,
                'end_date' => $validated['end_date'] ?? null,
            ];
        }

        $block->update([
            'visibility_rules' => ! empty($visibilityRules) ? $visibilityRules : null,
        ]);

        // Log activity
        if (Auth::check()) {
            $this->activityLogService->logAction(
                Auth::user(),
                'updated',
                "Updated visibility rules for block '{$block->block_type}' in page '{$page->title}'",
                $page,
                ['block_id' => $block->id, 'block_type' => $block->block_type, 'old_rules' => $oldVisibilityRules, 'new_rules' => $block->visibility_rules],
                $request
            );
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Block visibility rules updated successfully.',
                'visibility_rules' => $block->visibility_rules,
            ]);
        }

        return back()->with('success', 'Block visibility rules updated.');
    }

    public function save(Request $request, CmsPage $page)
    {
        // Parse blocks JSON string before validation if it's a string
        $blocksData = $request->input('blocks');
        if (is_string($blocksData) && ! empty($blocksData)) {
            try {
                $decodedBlocks = json_decode($blocksData, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decodedBlocks)) {
                    // Replace the blocks input with the decoded array
                    $request->request->set('blocks', $decodedBlocks);
                } else {
                    // If JSON decode fails, set to empty array
                    $request->request->set('blocks', []);
                }
            } catch (\Exception $e) {
                // If JSON decode fails, set to empty array
                $request->request->set('blocks', []);
            }
        }

        try {
            $validated = $request->validate([
                'title' => 'nullable|string|max:255',
                'slug' => 'nullable|string|max:255|unique:cms_pages,slug,'.$page->id,
                'status' => 'nullable|in:draft,published,archived',
                'seo_title' => 'nullable|string|max:255',
                'seo_description' => 'nullable|string',
                'custom_css' => 'nullable|string',
                'body_bg_color' => 'nullable|string|regex:/^#?[0-9A-Fa-f]{6}$/',
                'card_bg_color' => 'nullable|string|regex:/^#?[0-9A-Fa-f]{6}$/',
                'blocks' => 'nullable|array',
                'publish' => 'nullable|string|in:1,0,true,false',
            ]);

            // Normalize publish value
            if (isset($validated['publish'])) {
                $validated['publish'] = in_array($validated['publish'], ['1', 'true', true], true);
            }

            // Normalize color values (ensure they start with #)
            if (isset($validated['body_bg_color']) && ! empty($validated['body_bg_color']) && ! str_starts_with($validated['body_bg_color'], '#')) {
                $validated['body_bg_color'] = '#'.$validated['body_bg_color'];
            }
            if (isset($validated['card_bg_color']) && ! empty($validated['card_bg_color']) && ! str_starts_with($validated['card_bg_color'], '#')) {
                $validated['card_bg_color'] = '#'.$validated['card_bg_color'];
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors' => $e->errors(),
                ], 422);
            }
            throw $e;
        }

        // Normalize blocks data before transaction (for use in activity log)
        $blocksData = $validated['blocks'] ?? [];

        // If blocks data is sent as JSON string, decode it
        if (is_string($blocksData)) {
            $blocksData = json_decode($blocksData, true) ?? [];
        }

        // Ensure blocks data is an array
        if (! is_array($blocksData)) {
            $blocksData = [];
        }

        DB::transaction(function () use ($page, $validated, &$blocksData) {
            // Update page settings if provided
            $pageUpdate = [];
            if (isset($validated['title'])) {
                $pageUpdate['title'] = $validated['title'];
            }
            if (isset($validated['slug'])) {
                $pageUpdate['slug'] = $validated['slug'];
            }
            if (isset($validated['status'])) {
                $pageUpdate['status'] = $validated['status'];
            }
            if (isset($validated['seo_title'])) {
                $pageUpdate['seo_title'] = $validated['seo_title'];
            }
            if (isset($validated['seo_description'])) {
                $pageUpdate['seo_description'] = $validated['seo_description'];
            }
            if (isset($validated['custom_css'])) {
                $pageUpdate['custom_css'] = $validated['custom_css'];
            }
            if (isset($validated['body_bg_color'])) {
                $pageUpdate['body_bg_color'] = $validated['body_bg_color'];
            }
            if (isset($validated['card_bg_color'])) {
                $pageUpdate['card_bg_color'] = $validated['card_bg_color'];
            }
            // If publish is requested, override status
            if (! empty($validated['publish'])) {
                $pageUpdate['status'] = 'published';
                $pageUpdate['published_at'] = now();
            }

            if (! empty($pageUpdate)) {
                $page->update($pageUpdate);
            }

            // Ensure blocks data is an array (redundant check but safe)
            if (! is_array($blocksData)) {
                $blocksData = [];
            }

            // Get existing blocks
            $existingBlocks = $page->blocks()->get()->keyBy('id');
            $processedBlockIds = [];

            // Save or update blocks
            foreach ($blocksData as $index => $blockData) {
                $blockId = $blockData['id'] ?? null;
                $blockType = $blockData['block_type'] ?? $blockData['type'] ?? null;
                $content = $this->normalizeContent($blockData['content'] ?? null);
                $width = $blockData['width'] ?? 'full';
                $order = $blockData['order'] ?? $index;

                if (! $blockType) {
                    continue;
                }

                // Validate width value
                $validWidths = ['full', 'two-thirds', 'half', 'third', 'quarter'];
                if (! in_array($width, $validWidths)) {
                    $width = 'full'; // Default to full if invalid
                }

                // Validate hero_section content if block_type is hero_section
                if ($blockType === 'hero_section') {
                    $this->validateHeroSectionContent($content);
                }

                if ($blockId && $existingBlocks->has($blockId)) {
                    // Update existing block
                    $existingBlocks->get($blockId)->update([
                        'block_type' => $blockType,
                        'content' => $content,
                        'width' => $width,
                        'order' => (int) $order,
                    ]);
                    $processedBlockIds[] = $blockId;
                } else {
                    // Create new block
                    $newBlock = $page->blocks()->create([
                        'block_type' => $blockType,
                        'content' => $content,
                        'width' => $width,
                        'order' => (int) $order,
                    ]);
                    $processedBlockIds[] = $newBlock->id;
                }
            }

            // Delete blocks that are no longer in the blocks array
            $blocksToDelete = $existingBlocks->keys()->diff($processedBlockIds);
            if ($blocksToDelete->count() > 0) {
                CmsPageBlock::whereIn('id', $blocksToDelete)->delete();
            }
        });

        // Log activity
        if (Auth::check()) {
            $action = ! empty($validated['publish']) ? 'published' : 'updated';
            $description = ! empty($validated['publish'])
                ? "Saved and published page '{$page->title}'"
                : "Saved page '{$page->title}'";

            $this->activityLogService->logAction(
                Auth::user(),
                $action,
                $description,
                $page->fresh(),
                [
                    'blocks_count' => count($blocksData),
                    'published' => ! empty($validated['publish']),
                ],
                $request
            );
        }

        $message = ! empty($validated['publish']) ? 'Page saved and published successfully.' : 'Page saved successfully.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'page' => $page->fresh(['blocks']),
            ]);
        }

        return redirect()->route('admin.cms.pages.builder', $page)->with('success', $message);
    }

    public function publish(CmsPage $page)
    {
        $page->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        // Log activity
        if (Auth::check()) {
            $this->activityLogService->logAction(
                Auth::user(),
                'published',
                "Published page '{$page->title}'",
                $page,
                ['status' => 'published'],
                request()
            );
        }

        return back()->with('success', 'Page published.');
    }

    public function unpublish(CmsPage $page)
    {
        $page->update([
            'status' => 'draft',
            'published_at' => null,
        ]);

        // Log activity
        if (Auth::check()) {
            $this->activityLogService->logAction(
                Auth::user(),
                'updated',
                "Unpublished page '{$page->title}' (set to draft)",
                $page,
                ['status' => 'draft'],
                request()
            );
        }

        return back()->with('success', 'Page set to draft.');
    }

    /**
     * Show preview of page with blocks loaded from database
     */
    public function showPreview(CmsPage $page, Request $request)
    {
        // Load page with blocks ordered by order column
        $page->load(['blocks' => function ($query) {
            $query->orderBy('order');
        }]);

        // Log activity
        if (Auth::check()) {
            $this->activityLogService->logAction(
                Auth::user(),
                'viewed',
                "Viewed preview of page '{$page->title}'",
                $page,
                null,
                $request
            );
        }

        // Format blocks data for preview view
        $blocksData = $page->blocks->map(function ($block) {
            return [
                'id' => $block->id,
                'block_type' => $block->block_type,
                'type' => $block->block_type,
                'content' => $block->content ?? [],
                'width' => $block->width ?? 'full',
                'order' => $block->order ?? 0,
                'visibility_rules' => $block->visibility_rules ?? null,
            ];
        })->filter(function ($block) {
            // Filter blocks based on visibility rules
            return $this->shouldShowBlock($block);
        })->values()->toArray();

        return view('admin.cms.pages.preview', compact('page', 'blocksData'));
    }

    public function preview(Request $request, CmsPage $page)
    {
        // Collect blocks data from request
        $blocksData = $request->input('blocks', []);

        // Log activity
        if (Auth::check()) {
            $this->activityLogService->logAction(
                Auth::user(),
                'viewed',
                "Previewed page '{$page->title}'",
                $page,
                ['blocks_count' => is_array($blocksData) ? count($blocksData) : 0],
                $request
            );
        }

        // If blocks data is sent as JSON string, decode it
        if (is_string($blocksData)) {
            $blocksData = json_decode($blocksData, true) ?? [];
        }

        // Ensure blocks data is an array
        if (! is_array($blocksData)) {
            $blocksData = [];
        }

        // Merge with saved blocks to get full content (especially for images that were stripped)
        if (! empty($blocksData)) {
            $savedBlocks = $page->blocks()->get()->keyBy('id');

            foreach ($blocksData as &$block) {
                $blockId = $block['id'] ?? null;

                // If block ID exists and it's a saved block, merge with saved data
                if ($blockId && $savedBlocks->has($blockId)) {
                    $savedBlock = $savedBlocks->get($blockId);
                    $savedContent = $savedBlock->content ?? [];

                    // Merge saved content with preview content (preview takes precedence)
                    if (is_array($savedContent)) {
                        $previewContent = $block['content'] ?? [];

                        // Restore missing or empty image sources from saved content
                        if (empty($previewContent['src']) && ! empty($savedContent['src'])) {
                            $previewContent['src'] = $savedContent['src'];
                        }
                        if (empty($previewContent['backgroundImage']) && ! empty($savedContent['backgroundImage'])) {
                            $previewContent['backgroundImage'] = $savedContent['backgroundImage'];
                        }

                        // Handle gallery images array
                        if (isset($previewContent['images']) && is_array($previewContent['images'])) {
                            $savedImages = $savedContent['images'] ?? [];
                            foreach ($previewContent['images'] as $idx => &$img) {
                                // If preview image src is empty, use saved image if available
                                if (empty($img['src']) && isset($savedImages[$idx]['src']) && ! empty($savedImages[$idx]['src'])) {
                                    $img['src'] = $savedImages[$idx]['src'];
                                }
                            }
                        } elseif (empty($previewContent['images']) && ! empty($savedContent['images'])) {
                            // If preview has no images but saved has, use saved images
                            $previewContent['images'] = $savedContent['images'];
                        }

                        // Merge saved content as fallback for other fields (preview takes precedence)
                        $block['content'] = array_merge($savedContent, $previewContent);
                    }

                    // Use saved width if not provided in preview
                    if (empty($block['width'])) {
                        $block['width'] = $savedBlock->width ?? 'full';
                    }

                    // Ensure block_type is set from saved block
                    if (empty($block['block_type']) && ! empty($savedBlock->block_type)) {
                        $block['block_type'] = $savedBlock->block_type;
                        $block['type'] = $savedBlock->block_type;
                    }

                    // Get visibility rules from saved block
                    if (! isset($block['visibility_rules'])) {
                        $block['visibility_rules'] = $savedBlock->visibility_rules ?? null;
                    }
                } else {
                    // For blocks without ID or unsaved blocks, ensure content is properly set
                    // This handles temp blocks that might have base64 images
                    if (empty($block['content'])) {
                        $block['content'] = [];
                    }
                    // Temp blocks don't have visibility rules yet (they need to be saved first)
                    if (! isset($block['visibility_rules'])) {
                        $block['visibility_rules'] = null;
                    }
                }
            }
            unset($block); // Break reference
        }

        // Filter blocks based on visibility rules
        $blocksData = array_filter($blocksData, function ($block) {
            return $this->shouldShowBlock($block);
        });

        // Sort blocks by order if provided
        if (! empty($blocksData)) {
            usort($blocksData, function ($a, $b) {
                $orderA = $a['order'] ?? 999;
                $orderB = $b['order'] ?? 999;

                return $orderA <=> $orderB;
            });
        }

        // Use custom_css from request if provided (unsaved changes), otherwise use page's saved custom_css
        if ($request->has('custom_css')) {
            $page->custom_css = $request->input('custom_css');
        }

        // Use body_bg_color from request if provided, otherwise use page's saved body_bg_color
        if ($request->has('body_bg_color')) {
            $page->body_bg_color = $request->input('body_bg_color');
        }

        // Use card_bg_color from request if provided, otherwise use page's saved card_bg_color
        if ($request->has('card_bg_color')) {
            $page->card_bg_color = $request->input('card_bg_color');
        }

        return view('admin.cms.pages.preview', compact('page', 'blocksData'));
    }

    /**
     * Determine if a block should be shown based on visibility rules
     */
    private function shouldShowBlock($block)
    {
        $rules = $block['visibility_rules'] ?? null;

        // If no rules or rules not enabled, show the block
        if (empty($rules) || ! ($rules['enabled'] ?? false)) {
            return true;
        }

        $now = now();

        // Check start date
        if (! empty($rules['start_date'])) {
            try {
                $startDate = \Carbon\Carbon::parse($rules['start_date']);
                if ($now->lt($startDate)) {
                    return false; // Before start date, hide block
                }
            } catch (\Exception $e) {
                // Invalid date, ignore this rule
            }
        }

        // Check end date
        if (! empty($rules['end_date'])) {
            try {
                $endDate = \Carbon\Carbon::parse($rules['end_date']);
                if ($now->gt($endDate)) {
                    return false; // After end date, hide block
                }
            } catch (\Exception $e) {
                // Invalid date, ignore this rule
            }
        }

        // Within date range or no dates set, show block
        return true;
    }

    private function normalizeContent($content)
    {
        if (is_array($content)) {
            return $content;
        }

        if (is_string($content) && $content !== '') {
            try {
                return json_decode($content, true, 512, JSON_THROW_ON_ERROR);
            } catch (\Throwable $e) {
                return ['raw' => $content];
            }
        }

        return [];
    }

    /**
     * Validate hero_section block content
     */
    private function validateHeroSectionContent($content)
    {
        if (! is_array($content)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'content' => ['Hero section content must be a valid JSON object.'],
            ]);
        }

        // Required fields
        if (empty($content['heading'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'content.heading' => ['Heading is required for hero section.'],
            ]);
        }

        if (empty($content['background_type']) || ! in_array($content['background_type'], ['image', 'video', 'color'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'content.background_type' => ['Background type must be "image", "video", or "color".'],
            ]);
        }

        if (empty($content['alignment']) || ! in_array($content['alignment'], ['left', 'center', 'right'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'content.alignment' => ['Alignment must be "left", "center", or "right".'],
            ]);
        }

        // Validate background-specific fields
        if ($content['background_type'] === 'image' && ! empty($content['background_image_url']) && ! is_string($content['background_image_url'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'content.background_image_url' => ['Background image URL must be a string.'],
            ]);
        }

        if ($content['background_type'] === 'video' && ! empty($content['background_video_url']) && ! is_string($content['background_video_url'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'content.background_video_url' => ['Background video URL must be a string.'],
            ]);
        }

        if ($content['background_type'] === 'color' && ! empty($content['background_color']) && ! preg_match('/^#[0-9A-Fa-f]{6}$/', $content['background_color'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'content.background_color' => ['Background color must be a valid hex color code (e.g., #FF0000).'],
            ]);
        }

        // Validate optional fields
        if (isset($content['overlay_color']) && ! empty($content['overlay_color']) && ! preg_match('/^#[0-9A-Fa-f]{6}$/', $content['overlay_color'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'content.overlay_color' => ['Overlay color must be a valid hex color code (e.g., #FF0000).'],
            ]);
        }

        if (isset($content['overlay_opacity']) && $content['overlay_opacity'] !== null) {
            $opacity = is_numeric($content['overlay_opacity']) ? (float) $content['overlay_opacity'] : null;
            if ($opacity === null || $opacity < 0 || $opacity > 1) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'content.overlay_opacity' => ['Overlay opacity must be a number between 0.0 and 1.0.'],
                ]);
            }
        }

        if (isset($content['height']) && ! empty($content['height']) && ! in_array($content['height'], ['small', 'medium', 'large', 'full_screen'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'content.height' => ['Height must be "small", "medium", "large", or "full_screen".'],
            ]);
        }

        if (isset($content['button_target']) && ! empty($content['button_target']) && ! in_array($content['button_target'], ['_self', '_blank'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'content.button_target' => ['Button target must be "_self" or "_blank".'],
            ]);
        }

        if (isset($content['text_color']) && ! empty($content['text_color']) && ! preg_match('/^#[0-9A-Fa-f]{6}$/', $content['text_color'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'content.text_color' => ['Text color must be a valid hex color code (e.g., #FF0000).'],
            ]);
        }
    }

    /**
     * Bulk delete pages
     */
    public function bulkDelete(Request $request)
    {
        $validated = $request->validate([
            'page_slugs' => 'required|array',
            'page_slugs.*' => 'string|exists:cms_pages,slug',
        ]);

        try {
            $deletedCount = 0;
            $failedCount = 0;
            $errors = [];

            foreach ($validated['page_slugs'] as $slug) {
                try {
                    $page = CmsPage::where('slug', $slug)->first();
                    if ($page) {
                        // Log activity before deletion
                        if (Auth::check()) {
                            $this->activityLogService->logDeleted(Auth::user(), $page, $request);
                        }
                        $page->delete();
                        $deletedCount++;
                    } else {
                        $failedCount++;
                        $errors[] = "Page with slug '{$slug}' not found.";
                    }
                } catch (\Exception $e) {
                    $failedCount++;
                    $errors[] = "Page with slug '{$slug}': ".$e->getMessage();
                }
            }

            $message = "Bulk delete completed. {$deletedCount} page(s) deleted successfully.";
            if ($failedCount > 0) {
                $message .= " {$failedCount} page(s) could not be deleted.";
            }

            // Log bulk delete activity
            if (Auth::check() && $deletedCount > 0) {
                $this->activityLogService->logAction(
                    Auth::user(),
                    'bulk_deleted',
                    'Bulk deleted CMS pages',
                    null,
                    ['count' => $deletedCount, 'failed_count' => $failedCount],
                    $request
                );
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'deleted_count' => $deletedCount,
                'failed_count' => $failedCount,
                'errors' => $errors,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Bulk delete failed: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Duplicate blocks from a source page to the target page
     */
    public function duplicateBlocks(Request $request, CmsPage $page)
    {
        $validated = $request->validate([
            'source_page_slug' => 'required|string|exists:cms_pages,slug',
        ]);

        try {
            $sourcePage = CmsPage::where('slug', $validated['source_page_slug'])->first();

            if (! $sourcePage) {
                return response()->json([
                    'success' => false,
                    'message' => 'Source page not found.',
                ], 404);
            }

            // Prevent duplicating from the same page
            if ($sourcePage->id === $page->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot duplicate blocks from the same page.',
                ], 400);
            }

            // Load blocks from source page ordered by order column
            $sourceBlocks = $sourcePage->blocks()->orderBy('order')->get();

            if ($sourceBlocks->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Page duplicated successfully. No blocks to clone.',
                    'blocks_cloned' => 0,
                ]);
            }

            // Clone all blocks from source page to target page
            DB::transaction(function () use ($sourceBlocks, $page) {
                foreach ($sourceBlocks as $sourceBlock) {
                    $page->blocks()->create([
                        'block_type' => $sourceBlock->block_type,
                        'content' => $sourceBlock->content,
                        'order' => $sourceBlock->order,
                        'width' => $sourceBlock->width ?? 'full',
                        'note' => $sourceBlock->note ?? null,
                    ]);
                }
            });

            $clonedCount = $sourceBlocks->count();

            // Log activity
            if (Auth::check()) {
                $this->activityLogService->logAction(
                    Auth::user(),
                    'created',
                    "Duplicated {$clonedCount} block(s) from page '{$sourcePage->title}' to page '{$page->title}'",
                    $page,
                    [
                        'source_page_id' => $sourcePage->id,
                        'source_page_title' => $sourcePage->title,
                        'blocks_cloned' => $clonedCount,
                    ],
                    $request
                );
            }

            return response()->json([
                'success' => true,
                'message' => "Page duplicated successfully. {$clonedCount} block(s) cloned.",
                'blocks_cloned' => $clonedCount,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to duplicate blocks: '.$e->getMessage(),
            ], 500);
        }
    }
}
