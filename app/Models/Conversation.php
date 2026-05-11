<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Conversation extends Model
{
    protected $fillable = [];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function latestMessage()
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    /**
     * Find or create a conversation between two users.
     */
    public static function between(int $userA, int $userB): self
    {
        $conversation = static::whereHas('users', function ($q) use ($userA) {
            $q->where('user_id', $userA);
        })->whereHas('users', function ($q) use ($userB) {
            $q->where('user_id', $userB);
        })->first();

        if (!$conversation) {
            $conversation = static::create();
            $conversation->users()->attach([$userA, $userB]);
        }

        return $conversation;
    }
}
