<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'is_blacklisted',
        'account_status',
        'dob',
        'phone',
        'whatsapp',
        'profile_image',
        'bio',
        'preferences',
        'timezone',
        'language',
        'date_format',
        'time_format',
        'email_notifications',
        'push_notifications',
        'sms_notifications',
        'theme',
        'items_per_page',
        'auto_save',
        'show_tooltips',
        'compact_mode',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'dob' => 'date',
            'is_blacklisted' => 'boolean',
            'preferences' => 'array',
            'email_notifications' => 'boolean',
            'push_notifications' => 'boolean',
            'sms_notifications' => 'boolean',
            'auto_save' => 'boolean',
            'show_tooltips' => 'boolean',
            'compact_mode' => 'boolean',
        ];
    }

    public function getProfileImageUrlAttribute(): ?string
    {
        if (! $this->profile_image) {
            return null;
        }
        if (preg_match('#^https?://#i', $this->profile_image)) {
            return $this->profile_image;
        }

        return asset('storage/'.$this->profile_image);
    }

    // Relationships

    public function vendorDiscounts(): HasMany
    {
        return $this->hasMany(Discount::class, 'vendor_id');
    }

    public function adminBlogPosts(): HasMany
    {
        return $this->hasMany(BlogPost::class, 'admin_id');
    }

    public function adminPopups(): HasMany
    {
        return $this->hasMany(Popup::class, 'admin_id');
    }

    public function loginSessions(): HasMany
    {
        return $this->hasMany(UserLoginSession::class);
    }

    /**
     * Get the user's active login sessions
     */
    public function activeLoginSessions(): HasMany
    {
        return $this->loginSessions()->where('is_active', true);
    }

    /**
     * Get the user's recent login sessions
     */
    public function recentLoginSessions($days = 30): HasMany
    {
        return $this->loginSessions()->where('login_at', '>=', now()->subDays($days));
    }

    /**
     * Get the user's vendor details (one-to-one relationship with user_vendors table)
     */
    public function vendorDetails()
    {
        return DB::table('user_vendors')->where('user_id', $this->id)->first();
    }

    /**
     * Check if the user is a vendor
     */
    public function isVendor(): bool
    {
        return $this->role === 'vendor';
    }

    /**
     * Get vendors that are branches of this vendor
     * (vendors that belong to this vendor)
     */
    public function branches(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'vendor_branches',
            'vendor_id',
            'branch_id'
        )
            ->withPivot('status', 'notes')
            ->withTimestamps()
            ->where('users.role', 'vendor');
    }

    /**
     * Get vendors that this vendor is a branch of
     * (parent vendors that this vendor belongs to)
     */
    public function parentVendors(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'vendor_branches',
            'branch_id',
            'vendor_id'
        )
            ->withPivot('status', 'notes')
            ->withTimestamps()
            ->where('users.role', 'vendor');
    }

    /**
     * Attach a branch vendor to this vendor
     *
     * @param  int|User  $branch  The branch vendor ID or User instance
     * @param  array  $attributes  Additional attributes (status, notes)
     */
    public function attachBranch($branch, array $attributes = []): void
    {
        $branchId = $branch instanceof User ? $branch->id : $branch;

        // Prevent self-referencing
        if ($branchId == $this->id) {
            throw new \InvalidArgumentException('A vendor cannot be its own branch.');
        }

        // Ensure the branch is a vendor
        $branchUser = $branch instanceof User ? $branch : User::findOrFail($branchId);
        if (! $branchUser->isVendor()) {
            throw new \InvalidArgumentException('Branch must be a vendor.');
        }

        // Prevent duplicate relationships
        if ($this->branches()->where('branch_id', $branchId)->exists()) {
            throw new \InvalidArgumentException('This branch relationship already exists.');
        }

        $this->branches()->attach($branchId, array_merge([
            'status' => 'active',
        ], $attributes));
    }

    /**
     * Detach a branch vendor from this vendor
     *
     * @param  int|User  $branch  The branch vendor ID or User instance
     * @return int Number of detached relationships
     */
    public function detachBranch($branch): int
    {
        $branchId = $branch instanceof User ? $branch->id : $branch;

        return $this->branches()->detach($branchId);
    }

    /**
     * Sync branch vendors (replace all branches with the given ones)
     *
     * @param  array  $branchIds  Array of branch vendor IDs
     * @param  bool  $detaching  Whether to detach branches not in the array
     */
    public function syncBranches(array $branchIds, bool $detaching = true): array
    {
        // Filter out self-reference and ensure all are numeric
        $branchIds = array_filter($branchIds, function ($id) {
            return $id != $this->id && is_numeric($id) && $id > 0;
        });

        // Convert to integers
        $branchIds = array_map('intval', $branchIds);
        $branchIds = array_unique($branchIds);

        // If no valid branch IDs, just detach all if detaching is enabled
        if (empty($branchIds)) {
            if ($detaching) {
                // Get all linked vendor IDs before deleting
                $linkedVendorIds = DB::table('vendor_branches')
                    ->where('vendor_id', $this->id)
                    ->pluck('branch_id')
                    ->toArray();

                // Remove this vendor -> branch relationships
                DB::table('vendor_branches')
                    ->where('vendor_id', $this->id)
                    ->delete();

                // Remove reverse relationships: branch -> this vendor
                if (! empty($linkedVendorIds)) {
                    DB::table('vendor_branches')
                        ->where('branch_id', $this->id)
                        ->whereIn('vendor_id', $linkedVendorIds)
                        ->delete();
                }

                return [];
            }

            return [];
        }

        // Ensure all are vendors
        $validVendors = User::whereIn('id', $branchIds)
            ->where('role', 'vendor')
            ->pluck('id')
            ->toArray();

        if (count($validVendors) !== count($branchIds)) {
            // Log invalid IDs but continue with valid ones
            $invalidIds = array_diff($branchIds, $validVendors);
            \Log::warning('Some branch IDs are not valid vendors', [
                'invalid_ids' => $invalidIds,
                'vendor_id' => $this->id,
                'valid_ids' => $validVendors,
            ]);
        }

        if (empty($validVendors)) {
            if ($detaching) {
                // Get all linked vendor IDs before deleting
                $linkedVendorIds = DB::table('vendor_branches')
                    ->where('vendor_id', $this->id)
                    ->pluck('branch_id')
                    ->toArray();

                // Remove this vendor -> branch relationships
                DB::table('vendor_branches')
                    ->where('vendor_id', $this->id)
                    ->delete();

                // Remove reverse relationships: branch -> this vendor
                if (! empty($linkedVendorIds)) {
                    DB::table('vendor_branches')
                        ->where('branch_id', $this->id)
                        ->whereIn('vendor_id', $linkedVendorIds)
                        ->delete();
                }
            }

            return [];
        }

        // Get current branch IDs
        $currentBranchIds = DB::table('vendor_branches')
            ->where('vendor_id', $this->id)
            ->pluck('branch_id')
            ->toArray();

        // Determine which to attach, detach, and keep
        $toAttach = array_diff($validVendors, $currentBranchIds);
        $toDetach = $detaching ? array_diff($currentBranchIds, $validVendors) : [];
        $toUpdate = array_intersect($validVendors, $currentBranchIds);

        // Detach branches not in the list - remove bidirectional relationships
        if (! empty($toDetach)) {
            // Remove this vendor -> branch relationships
            DB::table('vendor_branches')
                ->where('vendor_id', $this->id)
                ->whereIn('branch_id', $toDetach)
                ->delete();

            // Remove reverse relationships: branch -> this vendor
            DB::table('vendor_branches')
                ->where('branch_id', $this->id)
                ->whereIn('vendor_id', $toDetach)
                ->delete();
        }

        // Attach new branches - create bidirectional relationships and link all new branches to each other
        if (! empty($toAttach)) {
            $insertData = [];
            $now = now();
            // Track pairs we're about to insert to prevent duplicates within this batch
            $pendingPairs = [];

            // Get all existing linked vendors (for complete graph linking)
            // Include both directions: vendor_id = this->id and branch_id = $this->id
            $existingLinkedIds = DB::table('vendor_branches')
                ->where(function ($query) {
                    $query->where('vendor_id', $this->id)
                        ->orWhere('branch_id', $this->id);
                })
                ->get()
                ->map(function ($row) {
                    return $row->vendor_id == $this->id ? $row->branch_id : $row->vendor_id;
                })
                ->unique()
                ->filter(fn ($id) => $id != $this->id)
                ->toArray();

            // Combine existing and new to create complete graph
            $allLinkedIds = array_unique(array_merge($existingLinkedIds, $toAttach));

            // Helper function to check if pair exists (in DB or pending)
            $pairExists = function ($id1, $id2) use (&$pendingPairs) {
                $pairKey = min($id1, $id2).'-'.max($id1, $id2);
                if (isset($pendingPairs[$pairKey])) {
                    return true;
                }
                $exists = DB::table('vendor_branches')
                    ->where(function ($query) use ($id1, $id2) {
                        $query->where(function ($q) use ($id1, $id2) {
                            $q->where('vendor_id', $id1)->where('branch_id', $id2);
                        })->orWhere(function ($q) use ($id1, $id2) {
                            $q->where('vendor_id', $id2)->where('branch_id', $id1);
                        });
                    })
                    ->exists();
                if ($exists) {
                    $pendingPairs[$pairKey] = true;
                }

                return $exists;
            };

            // Helper function to add pair to insert data
            $addPair = function ($id1, $id2, &$insertData, &$pendingPairs, $now) {
                $pairKey = min($id1, $id2).'-'.max($id1, $id2);
                if (! isset($pendingPairs[$pairKey])) {
                    $pendingPairs[$pairKey] = true;
                    $insertData[] = [
                        'vendor_id' => $id1,
                        'branch_id' => $id2,
                        'status' => 'active',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                    $insertData[] = [
                        'vendor_id' => $id2,
                        'branch_id' => $id1,
                        'status' => 'active',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            };

            foreach ($toAttach as $branchId) {
                // Create bidirectional relationship: this vendor <-> branch
                if (! $pairExists($this->id, $branchId)) {
                    $addPair($this->id, $branchId, $insertData, $pendingPairs, $now);
                }

                // Link this new branch to all other linked vendors (complete graph)
                // This ensures all vendors in the same group are linked to each other
                foreach ($allLinkedIds as $otherId) {
                    if ($otherId != $branchId && $otherId != $this->id) {
                        if (! $pairExists($branchId, $otherId)) {
                            $addPair($branchId, $otherId, $insertData, $pendingPairs, $now);
                        }
                    }
                }

                // Also link this new branch to all other new branches being added in this batch
                foreach ($toAttach as $otherNewBranchId) {
                    if ($otherNewBranchId != $branchId && $otherNewBranchId != $this->id) {
                        if (! $pairExists($branchId, $otherNewBranchId)) {
                            $addPair($branchId, $otherNewBranchId, $insertData, $pendingPairs, $now);
                        }
                    }
                }
            }

            if (! empty($insertData)) {
                // Deduplicate insert data to prevent unique constraint violations
                $uniqueInsertData = [];
                $seenPairs = [];
                foreach ($insertData as $row) {
                    $pairKey = min($row['vendor_id'], $row['branch_id']).'-'.max($row['vendor_id'], $row['branch_id']);
                    if (! isset($seenPairs[$pairKey])) {
                        $seenPairs[$pairKey] = true;
                        $uniqueInsertData[] = $row;
                    }
                }
                // Use insertOrIgnore as additional safety net
                if (! empty($uniqueInsertData)) {
                    DB::table('vendor_branches')->insertOrIgnore($uniqueInsertData);
                }
            }

            // Post-process: Ensure complete graph - link all newly added branches to each other
            // This handles the case where multiple branches are added at once
            if (count($toAttach) > 1) {
                $postInsertData = [];
                $now = now();

                // Get all linked IDs after insertion (including newly added ones)
                $finalLinkedIds = array_unique(array_merge($existingLinkedIds, $toAttach));

                // Create complete graph: link every vendor to every other vendor
                $postPendingPairs = [];
                foreach ($finalLinkedIds as $id1) {
                    foreach ($finalLinkedIds as $id2) {
                        if ($id1 != $id2 && $id1 != $this->id && $id2 != $this->id) {
                            $pairKey = min($id1, $id2).'-'.max($id1, $id2);
                            if (! isset($postPendingPairs[$pairKey])) {
                                // Check if relationship already exists in either direction
                                $linkExists = DB::table('vendor_branches')
                                    ->where(function ($query) use ($id1, $id2) {
                                        $query->where(function ($q) use ($id1, $id2) {
                                            $q->where('vendor_id', $id1)
                                                ->where('branch_id', $id2);
                                        })->orWhere(function ($q) use ($id1, $id2) {
                                            $q->where('vendor_id', $id2)
                                                ->where('branch_id', $id1);
                                        });
                                    })
                                    ->exists();

                                if (! $linkExists) {
                                    $postPendingPairs[$pairKey] = true;
                                    // Create bidirectional link
                                    $postInsertData[] = [
                                        'vendor_id' => $id1,
                                        'branch_id' => $id2,
                                        'status' => 'active',
                                        'created_at' => $now,
                                        'updated_at' => $now,
                                    ];
                                    $postInsertData[] = [
                                        'vendor_id' => $id2,
                                        'branch_id' => $id1,
                                        'status' => 'active',
                                        'created_at' => $now,
                                        'updated_at' => $now,
                                    ];
                                }
                            }
                        }
                    }
                }

                if (! empty($postInsertData)) {
                    // Deduplicate post-insert data to prevent unique constraint violations
                    $uniquePostInsertData = [];
                    $seenPairs = [];
                    foreach ($postInsertData as $row) {
                        $pairKey = min($row['vendor_id'], $row['branch_id']).'-'.max($row['vendor_id'], $row['branch_id']);
                        if (! isset($seenPairs[$pairKey])) {
                            $seenPairs[$pairKey] = true;
                            $uniquePostInsertData[] = $row;
                        }
                    }
                    // Use insertOrIgnore as additional safety net
                    if (! empty($uniquePostInsertData)) {
                        DB::table('vendor_branches')->insertOrIgnore($uniquePostInsertData);
                    }
                }
            }
        }

        // Update existing branches (update status and timestamp) - update both directions
        if (! empty($toUpdate)) {
            // Update this vendor -> branch relationships
            DB::table('vendor_branches')
                ->where('vendor_id', $this->id)
                ->whereIn('branch_id', $toUpdate)
                ->update([
                    'status' => 'active',
                    'updated_at' => now(),
                ]);

            // Update reverse relationships: branch -> this vendor
            DB::table('vendor_branches')
                ->where('branch_id', $this->id)
                ->whereIn('vendor_id', $toUpdate)
                ->update([
                    'status' => 'active',
                    'updated_at' => now(),
                ]);
        }

        return [
            'attached' => $toAttach,
            'detached' => $toDetach,
            'updated' => $toUpdate,
        ];
    }

    /**
     * Repair existing vendor branch relationships to ensure complete graph
     * This method ensures all vendors in the same group are linked to each other
     *
     * @return array Statistics about the repair operation
     */
    public static function repairVendorBranchGraph(): array
    {
        $stats = [
            'processed' => 0,
            'created' => 0,
            'skipped' => 0,
            'errors' => 0,
        ];

        // Get all unique vendor groups (connected components)
        $processedPairs = [];
        $allVendors = self::where('role', 'vendor')->pluck('id')->toArray();

        foreach ($allVendors as $vendorId) {
            // Get all linked vendors for this vendor (bidirectional)
            $linkedIds = DB::table('vendor_branches')
                ->where(function ($query) use ($vendorId) {
                    $query->where('vendor_id', $vendorId)
                        ->orWhere('branch_id', $vendorId);
                })
                ->get()
                ->map(function ($row) use ($vendorId) {
                    return $row->vendor_id == $vendorId ? $row->branch_id : $row->vendor_id;
                })
                ->unique()
                ->filter(fn ($id) => $id != $vendorId && in_array($id, $allVendors))
                ->toArray();

            if (empty($linkedIds)) {
                continue;
            }

            $stats['processed']++;
            $insertData = [];
            $now = now();

            // Create complete graph: link every vendor to every other vendor
            // Use a set to track pairs we've already processed to avoid duplicates
            foreach ($linkedIds as $id1) {
                foreach ($linkedIds as $id2) {
                    if ($id1 != $id2) {
                        // Create a unique key for this pair (smaller id first)
                        $pairKey = min($id1, $id2).'-'.max($id1, $id2);

                        // Skip if we've already processed this pair
                        if (isset($processedPairs[$pairKey])) {
                            continue;
                        }

                        // Check if relationship already exists in either direction
                        $linkExists = DB::table('vendor_branches')
                            ->where(function ($query) use ($id1, $id2) {
                                $query->where(function ($q) use ($id1, $id2) {
                                    $q->where('vendor_id', $id1)
                                        ->where('branch_id', $id2);
                                })->orWhere(function ($q) use ($id1, $id2) {
                                    $q->where('vendor_id', $id2)
                                        ->where('branch_id', $id1);
                                });
                            })
                            ->exists();

                        if (! $linkExists) {
                            // Create bidirectional link
                            $insertData[] = [
                                'vendor_id' => $id1,
                                'branch_id' => $id2,
                                'status' => 'active',
                                'created_at' => $now,
                                'updated_at' => $now,
                            ];
                            $insertData[] = [
                                'vendor_id' => $id2,
                                'branch_id' => $id1,
                                'status' => 'active',
                                'created_at' => $now,
                                'updated_at' => $now,
                            ];
                            $stats['created']++;
                            $processedPairs[$pairKey] = true;
                        } else {
                            $stats['skipped']++;
                            $processedPairs[$pairKey] = true;
                        }
                    }
                }
            }

            if (! empty($insertData)) {
                try {
                    // Insert in chunks to avoid issues
                    foreach (array_chunk($insertData, 100) as $chunk) {
                        DB::table('vendor_branches')->insertOrIgnore($chunk);
                    }
                } catch (\Exception $e) {
                    \Log::error('Error inserting vendor branch relationships', [
                        'error' => $e->getMessage(),
                        'vendor_id' => $vendorId,
                    ]);
                    $stats['errors']++;
                }
            }
        }

        return $stats;
    }

    /**
     * Get all unique categories from all vendor courses (courses module removed).
     *
     * @return \Illuminate\Support\Collection
     */
    public function getVendorCourseCategories()
    {
        return collect([]);
    }

    /**
     * Get categories for vendor (courses module removed).
     *
     * @return \Illuminate\Support\Collection
     */
    public function getVendorCourseCategoriesWithCounts()
    {
        return collect([]);
    }

    /**
     * Get the route key for the model (for route model binding)
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'username';
    }

    /**
     * Generate a unique username from name or email
     */
    public static function generateUsername(string $name, ?string $email = null, ?int $excludeId = null): string
    {
        // Try to generate from name first
        $baseUsername = Str::slug($name);

        // If name doesn't produce a good slug, try email
        if (empty($baseUsername) && $email) {
            $baseUsername = Str::before($email, '@');
            $baseUsername = Str::slug($baseUsername);
        }

        // Fallback to random string if both fail
        if (empty($baseUsername)) {
            $baseUsername = 'user_'.Str::random(8);
        }

        $username = $baseUsername;
        $counter = 1;

        while (static::where('username', $username)
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->exists()) {
            $username = $baseUsername.'-'.$counter;
            $counter++;
        }

        return $username;
    }

    /**
     * Boot method to auto-generate username if not provided
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            if (empty($user->username)) {
                $user->username = static::generateUsername($user->name, $user->email);
            } else {
                // Sanitize username - convert to lowercase and remove invalid characters
                $user->username = Str::slug($user->username, '-');
                // If sanitization results in empty, generate one
                if (empty($user->username)) {
                    $user->username = static::generateUsername($user->name, $user->email);
                }
            }
        });

        static::updating(function ($user) {
            // If username is being set to empty, regenerate it
            if (isset($user->attributes['username']) && empty($user->attributes['username']) && empty($user->original['username'])) {
                $user->username = static::generateUsername($user->name, $user->email, $user->id);
            } elseif (isset($user->attributes['username']) && ! empty($user->attributes['username'])) {
                // Sanitize username if being updated
                $user->username = Str::slug($user->attributes['username'], '-');
                // If sanitization results in empty, keep original or generate
                if (empty($user->username)) {
                    $user->username = $user->original['username'] ?? static::generateUsername($user->name, $user->email, $user->id);
                }
            }
        });
    }
}
