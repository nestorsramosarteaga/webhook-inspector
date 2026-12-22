<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
class Endpoint extends Model
{
    use HasUuids;

    /**
     * Random UUIDs: the URL is the only credential, so it must not be guessable.
     */
    public function newUniqueId(): string
    {
        return (string) str()->uuid();
    }

    /** @return HasMany<WebhookRequest, $this> */
    public function webhookRequests(): HasMany
    {
        return $this->hasMany(WebhookRequest::class);
    }
}
