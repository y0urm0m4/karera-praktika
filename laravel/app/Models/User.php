<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['login', 'password_hash', 'full_name', 'phone', 'email'])]
#[Hidden(['password_hash'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    public $timestamps = false;

    protected $authPasswordName = 'password_hash';

    protected $rememberTokenName = null;

    protected $dateFormat = 'Y-m-d H:i:s.u';

    protected static function booted(): void
    {
        static::softDeleted(function (User $user): void {
            $user->applications()->update(['deleted_at' => $user->getRawOriginal('deleted_at')]);
        });

        static::restoring(function (User $user): void {
            if ($user->trashed()) {
                $user->applications()->onlyTrashed()
                    ->where('deleted_at', $user->getRawOriginal('deleted_at'))
                    ->restore();
            }
        });
    }

    protected function casts(): array
    {
        return ['password_hash' => 'hashed'];
    }

    /** @return BelongsTo<Role, $this> */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /** @return HasMany<Application, $this> */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}
