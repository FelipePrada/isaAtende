<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Support\Str;

class User extends Authenticatable {
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'birthdate',
        'phone',
        'socials',
        'to_learn',
        'to_teach',
        'profile_id',
        'image_path',
        'cpf',
        'cnpj',
        'address',
        'contact_email',
        'whatsapp_1',
        'whatsapp_2',
        'whatsapp_3',
        'name_contact_1',
        'name_contact_2',
        'name_contact_3',
        'link_1',
        'link_2',
        'link_3',
        'first_login',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected $appends = ['image_url'];

    public static function boot() {
        parent::boot();

        static::creating(function ($user) {
            $user->slug = static::generateUniqueSlug($user->name);
        });
    }

    protected static function generateUniqueSlug($name) {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $count = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        return $slug;
    }

    public function sendPasswordResetNotification($token) {
        $this->notify(new ResetPasswordNotification($token));
    }

    public function getImageUrlAttribute() {
        return $this->image_path
            ? asset('storage/' . $this->image_path)
            : asset('img/default-user.png');
    }

    public function profile() {
        return $this->belongsTo(Profile::class);
    }

    public function events() {
        return $this->belongsToMany(Event::class, 'event_registrations')
            ->withPivot('ticket_code', 'registered_at', 'present')
            ->withTimestamps();
    }

    public function posts() {
        return $this->hasMany(Post::class);
    }

    public function likes() {
        return $this->hasMany(Like::class);
    }

    public function comments() {
        return $this->hasMany(Comment::class);
    }

    /** Quem me segue */
    public function followers() {
        return $this->belongsToMany(User::class, 'followers', 'user_id', 'follower_id');
    }

    /** Quem eu sigo */
    public function following() {
        return $this->belongsToMany(User::class, 'followers', 'follower_id', 'user_id');
    }

    public function viewedPosts() {
        return $this->belongsToMany(Post::class, 'post_views')->withTimestamps();
    }

    public function keywords() {
        return $this->belongsToMany(Keyword::class)->withTimestamps();
    }

    public function isAdmin(): bool {
        return $this->profile?->name === 'admin';
    }

    public function isSupplier(): bool {
        return in_array($this->profile?->name, ['prestador', 'fornecedor']);
    }

    public function isFollowing(User $user) {
        return $this->following()->where('user_id', $user->id)->exists();
    }
}
