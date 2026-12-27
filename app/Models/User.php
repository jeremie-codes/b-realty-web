<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'first_name', 'post_name', 'last_name', 'email', 'password', 'phone', 'phone2', 'language', 'status', 'role', 'document_type', 'document_path', 'professional_id', 'agent_verification_status', 'client_intentions', 'privacy_policy_accepted_at'])]
#[Hidden(['password', 'remember_token', 'document_path'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'privacy_policy_accepted_at' => 'datetime',
            'client_intentions' => 'array',
            'password' => 'hashed',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === 'admin' && $this->status === 'active';
    }

    public function ownedProperties(): HasMany
    {
        return $this->hasMany(Property::class, 'owner_id');
    }

    public function assignedProperties(): HasMany
    {
        return $this->hasMany(Property::class, 'agent_id');
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function viewingRequestsAsClient(): HasMany
    {
        return $this->hasMany(PropertyViewingRequest::class, 'client_id');
    }

    public function viewingRequestsAsAgent(): HasMany
    {
        return $this->hasMany(PropertyViewingRequest::class, 'agent_id');
    }

    public function financingApplications(): HasMany
    {
        return $this->hasMany(FinancingApplication::class);
    }

    public function agentRepresentationRequestsAsClient(): HasMany
    {
        return $this->hasMany(AgentRepresentationRequest::class, 'client_id');
    }

    public function agentRepresentationRequestsAsAgent(): HasMany
    {
        return $this->hasMany(AgentRepresentationRequest::class, 'agent_id');
    }

    public function isVerifiedAgent(): bool
    {
        return $this->role === 'agent'
            && $this->status === 'active'
            && $this->agent_verification_status === 'verified';
    }

}
