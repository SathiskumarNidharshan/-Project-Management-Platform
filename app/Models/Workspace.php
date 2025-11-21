<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Workspace extends Model
{
    use HasFactory;
    use HasUlids;
    use SoftDeletes;

    protected $fillable = [
        'owner_id',
        'name',
        'slug',
        'description',
        'color',
        'timezone',
        'settings',
        'archived_at',
    ];

    protected $casts = [
        'settings' => 'array',
        'archived_at' => 'datetime',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'workspace_members')
            ->using(WorkspaceMember::class)
            ->withPivot(['role', 'permissions', 'last_seen_at'])
            ->withTimestamps();
    }

    public function boards()
    {
        return $this->hasMany(Board::class)->orderBy('position');
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }

    public function automations()
    {
        return $this->hasMany(AutomationRule::class);
    }

    public function templates()
    {
        return $this->hasMany(Template::class);
    }

    public function wikiPages()
    {
        return $this->hasMany(WikiPage::class);
    }

    public function invitations()
    {
        return $this->hasMany(WorkspaceInvitation::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function membershipFor(User $user): ?WorkspaceMember
    {
        $member = $this->members()
            ->where('workspace_members.user_id', $user->id)
            ->first();

        return $member?->pivot;
    }

    public function roleFor(User $user): ?string
    {
        return $this->membershipFor($user)?->role ?? ($this->owner_id === $user->id ? 'admin' : null);
    }

    public function isAdmin(User $user): bool
    {
        return $this->owner_id === $user->id || $this->roleFor($user) === 'admin';
    }
}
