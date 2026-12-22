<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['method', 'path', 'query_string', 'headers', 'body', 'body_encoding', 'size', 'ip'])]
class WebhookRequest extends Model
{
    public const UPDATED_AT = null;

    protected function casts(): array
    {
        return ['headers' => 'array'];
    }

    /** @return BelongsTo<Endpoint, $this> */
    public function endpoint(): BelongsTo
    {
        return $this->belongsTo(Endpoint::class);
    }
}
