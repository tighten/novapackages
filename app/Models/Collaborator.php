<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Appends('name_with_username')]
#[RouteKey('github_username')]
#[Guarded(['id'])]
class Collaborator extends Model
{
    use HasFactory;

    public function allAuthoredPackages(): HasMany
    {
        return $this->hasMany(Package::class, 'author_id')->withoutGlobalScope('notDisabled');
    }

    public function authoredPackages(): HasMany
    {
        return $this->hasMany(Package::class, 'author_id');
    }

    public function contributedPackages(): BelongsToMany
    {
        return $this->belongsToMany(Package::class);
    }

    public function submittedPackages(): HasMany
    {
        return $this->hasMany(Package::class, 'submitter_id', 'user_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getnameWithUsernameAttribute()
    {
        if (! $this->github_username) {
            return $this->name;
        }

        return "{$this->name} ({$this->github_username})";
    }

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
        ];
    }

    #[Scope]
    protected function inRequest($query, $request)
    {
        return self::whereIn('id', array_merge([$request->input('author_id')], $request->input('contributors', [])));
    }
}
