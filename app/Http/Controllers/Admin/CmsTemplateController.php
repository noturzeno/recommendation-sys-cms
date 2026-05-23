<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsTemplate;
use App\Models\CmsTemplateBlock;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CmsTemplateController extends Controller
{
    protected ActivityLogService $activityLogService;

    public function __construct(ActivityLogService $activityLogService)
    {
        $this->activityLogService = $activityLogService;
    }

    public function index(Request $request)
    {
        $query = CmsTemplate::withCount(['pages', 'blocks']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $templates = $query->orderByDesc('created_at')->paginate(20);

        // Log activity
        if (Auth::check()) {
            $filters = $request->only(['search']);
            $this->activityLogService->logAction(
                Auth::user(),
                'viewed',
                'Viewed CMS templates list',
                null,
                ['filters' => $filters, 'total' => $templates->total()],
                $request
            );
        }

        // Return JSON for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'templates' => $templates,
            ]);
        }

        return view('admin.cms.templates.index', compact('templates'));
    }

    public function create(Request $request)
    {
        // Return JSON for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
            ]);
        }

        return view('admin.cms.templates.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:cms_templates,name',
            'slug' => 'nullable|string|max:255|unique:cms_templates,slug',
            'description' => 'nullable|string',
        ]);

        // Generate slug from name if not provided
        $slug = $validated['slug'] ?? Str::slug($validated['name']);
        if (CmsTemplate::where('slug', $slug)->exists()) {
            $slug = Str::slug($validated['name']).'-'.Str::random(6);
        }

        $template = CmsTemplate::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
        ]);

        // Log activity
        if (Auth::check()) {
            $this->activityLogService->logCreated(Auth::user(), $template, $request);
        }

        // Return JSON for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Template created successfully.',
                'template' => $template,
            ]);
        }

        return redirect()->route('admin.cms.templates.builder', $template)->with('success', 'Template created.');
    }

    public function edit(CmsTemplate $template, Request $request)
    {
        // Log activity
        if (Auth::check()) {
            $this->activityLogService->logViewed(Auth::user(), $template, $request);
        }

        // Return JSON for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'template' => $template,
            ]);
        }

        return view('admin.cms.templates.edit', compact('template'));
    }

    public function update(Request $request, CmsTemplate $template)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:cms_templates,name,'.$template->id,
            'slug' => 'nullable|string|max:255|unique:cms_templates,slug,'.$template->id,
            'description' => 'nullable|string',
        ]);

        // Generate slug from name if not provided
        if (empty($validated['slug'])) {
            $slug = Str::slug($validated['name']);
            if (CmsTemplate::where('slug', $slug)->where('id', '!=', $template->id)->exists()) {
                $slug = Str::slug($validated['name']).'-'.Str::random(6);
            }
            $validated['slug'] = $slug;
        }

        $originalData = $template->toArray();
        $template->update($validated);

        // Log activity
        if (Auth::check()) {
            $this->activityLogService->logUpdated(Auth::user(), $template, $originalData, $request);
        }

        // Return JSON for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Template updated successfully.',
                'template' => $template,
            ]);
        }

        return redirect()->route('admin.cms.templates.builder', $template)->with('success', 'Template updated.');
    }

    public function destroy(CmsTemplate $template, Request $request)
    {
        $templateName = $template->name;

        // Log activity before deletion
        if (Auth::check()) {
            $this->activityLogService->logDeleted(Auth::user(), $template, $request);
        }

        $template->delete();

        // Return JSON for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Template deleted successfully.',
            ]);
        }

        return redirect()->route('admin.cms.templates.index')->with('success', 'Template deleted.');
    }

    public function builder(CmsTemplate $template)
    {
        $template->load('blocks');

        // Log activity
        if (Auth::check()) {
            $this->activityLogService->logViewed(Auth::user(), $template, request());
        }

        return view('admin.cms.templates.builder', compact('template'));
    }

    public function storeBlock(Request $request, CmsTemplate $template)
    {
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

        $maxOrder = (int) $template->blocks()->max('order');

        $block = $template->blocks()->create([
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
                "Added block '{$validated['block_type']}' to template '{$template->name}'",
                $template,
                ['block_type' => $validated['block_type'], 'block_id' => $block->id],
                $request
            );
        }

        return redirect()->route('admin.cms.templates.builder', $template)->with('success', 'Block added.');
    }

    public function updateBlock(Request $request, CmsTemplate $template, CmsTemplateBlock $block)
    {
        abort_unless($block->template_id === $template->id, 404);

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
                "Updated block '{$validated['block_type']}' in template '{$template->name}'",
                $template,
                ['block_type' => $validated['block_type'], 'block_id' => $block->id],
                $request
            );
        }

        return redirect()->route('admin.cms.templates.builder', $template)->with('success', 'Block updated.');
    }

    public function destroyBlock(CmsTemplate $template, CmsTemplateBlock $block)
    {
        abort_unless($block->template_id === $template->id, 404);

        $blockType = $block->block_type;

        // Log activity before deletion
        if (Auth::check()) {
            $this->activityLogService->logAction(
                Auth::user(),
                'deleted',
                "Deleted block '{$blockType}' from template '{$template->name}'",
                $template,
                ['block_type' => $blockType, 'block_id' => $block->id],
                request()
            );
        }

        $block->delete();

        return redirect()->route('admin.cms.templates.builder', $template)->with('success', 'Block deleted.');
    }

    public function reorderBlocks(Request $request, CmsTemplate $template)
    {
        $data = $request->validate([
            'orders' => 'required|array',
        ]);

        DB::transaction(function () use ($data, $template) {
            foreach ($data['orders'] as $blockId => $order) {
                CmsTemplateBlock::where('template_id', $template->id)->where('id', $blockId)->update(['order' => (int) $order]);
            }
        });

        // Log activity
        if (Auth::check()) {
            $this->activityLogService->logAction(
                Auth::user(),
                'updated',
                "Reordered blocks in template '{$template->name}'",
                $template,
                ['blocks_count' => count($data['orders'])],
                request()
            );
        }

        return back()->with('success', 'Blocks reordered.');
    }

    public function save(Request $request, CmsTemplate $template)
    {
        // Parse blocks JSON string before validation if it's a string
        $blocksData = $request->input('blocks');
        if (is_string($blocksData) && ! empty($blocksData)) {
            try {
                $decodedBlocks = json_decode($blocksData, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decodedBlocks)) {
                    $request->request->set('blocks', $decodedBlocks);
                } else {
                    $request->request->set('blocks', []);
                }
            } catch (\Exception $e) {
                $request->request->set('blocks', []);
            }
        }

        try {
            $validated = $request->validate([
                'name' => 'nullable|string|max:255|unique:cms_templates,name,'.$template->id,
                'slug' => 'nullable|string|max:255|unique:cms_templates,slug,'.$template->id,
                'description' => 'nullable|string',
                'blocks' => 'nullable|array',
            ]);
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

        DB::transaction(function () use ($template, $validated, &$blocksData) {
            // Update template settings if provided
            $templateUpdate = [];
            if (isset($validated['name'])) {
                $templateUpdate['name'] = $validated['name'];
            }
            if (isset($validated['slug'])) {
                $templateUpdate['slug'] = $validated['slug'];
            }
            if (isset($validated['description'])) {
                $templateUpdate['description'] = $validated['description'];
            }

            if (! empty($templateUpdate)) {
                $template->update($templateUpdate);
            }

            // Ensure blocks data is an array (redundant check but safe)
            if (! is_array($blocksData)) {
                $blocksData = [];
            }

            // Get existing blocks
            $existingBlocks = $template->blocks()->get()->keyBy('id');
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
                    $newBlock = $template->blocks()->create([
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
                CmsTemplateBlock::whereIn('id', $blocksToDelete)->delete();
            }
        });

        // Log activity
        if (Auth::check()) {
            $this->activityLogService->logAction(
                Auth::user(),
                'updated',
                "Saved template '{$template->name}'",
                $template->fresh(),
                [
                    'blocks_count' => count($blocksData),
                ],
                $request
            );
        }

        $message = 'Template saved successfully.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'template' => $template->fresh(['blocks']),
            ]);
        }

        return redirect()->route('admin.cms.templates.builder', $template)->with('success', $message);
    }

    public function preview(Request $request, CmsTemplate $template)
    {
        // Collect blocks data from request
        $blocksData = $request->input('blocks', []);

        // Log activity
        if (Auth::check()) {
            $this->activityLogService->logAction(
                Auth::user(),
                'viewed',
                "Previewed template '{$template->name}'",
                $template,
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

        // Merge with saved blocks to get full content
        if (! empty($blocksData)) {
            $savedBlocks = $template->blocks()->get()->keyBy('id');

            foreach ($blocksData as &$block) {
                $blockId = $block['id'] ?? null;

                // If block ID exists and it's a saved block, merge with saved data
                if ($blockId && $savedBlocks->has($blockId)) {
                    $savedBlock = $savedBlocks->get($blockId);
                    $savedContent = $savedBlock->content ?? [];

                    // Merge saved content with preview content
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
                                if (empty($img['src']) && isset($savedImages[$idx]['src']) && ! empty($savedImages[$idx]['src'])) {
                                    $img['src'] = $savedImages[$idx]['src'];
                                }
                            }
                        } elseif (empty($previewContent['images']) && ! empty($savedContent['images'])) {
                            $previewContent['images'] = $savedContent['images'];
                        }

                        $block['content'] = array_merge($savedContent, $previewContent);
                    }

                    if (empty($block['width'])) {
                        $block['width'] = $savedBlock->width ?? 'full';
                    }

                    if (empty($block['block_type']) && ! empty($savedBlock->block_type)) {
                        $block['block_type'] = $savedBlock->block_type;
                        $block['type'] = $savedBlock->block_type;
                    }
                } else {
                    if (empty($block['content'])) {
                        $block['content'] = [];
                    }
                }
            }
            unset($block);
        }

        // Sort blocks by order if provided
        if (! empty($blocksData)) {
            usort($blocksData, function ($a, $b) {
                $orderA = $a['order'] ?? 999;
                $orderB = $b['order'] ?? 999;

                return $orderA <=> $orderB;
            });
        }

        return view('admin.cms.templates.preview', compact('template', 'blocksData'));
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
}
