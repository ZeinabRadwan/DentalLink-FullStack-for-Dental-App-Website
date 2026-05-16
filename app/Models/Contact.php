<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    public const TYPE_WHATSAPP = 'whatsapp';
    public const TYPE_CALL = 'call';
    public const TYPE_EMAIL = 'email';
    public const TYPE_EXAM = 'exam';
    public const TYPE_SUPPORT = 'support';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    protected $fillable = [
        'type',
        'label',
        'link',
        'icon',
        'status',
        'sort_order',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function resolvedHref(): string
    {
        $link = $this->link ?? '#';

        if ($this->type === self::TYPE_CALL && $link !== '#' && ! preg_match('/^tel:/i', $link)) {
            return 'tel:'.preg_replace('/\s+/', '', $link);
        }

        if ($this->type === self::TYPE_EMAIL && $link !== '#' && ! preg_match('/^mailto:/i', $link)) {
            return 'mailto:'.$link;
        }

        return $link;
    }

    public function opensInNewTab(): bool
    {
        return ! in_array($this->type, [self::TYPE_CALL, self::TYPE_EMAIL], true);
    }

    public static function quickSet($contacts): array
    {
        $collection = $contacts instanceof \Illuminate\Support\Collection
            ? $contacts
            : collect($contacts);

        $whatsapp = $collection->firstWhere('type', self::TYPE_WHATSAPP);
        $call = $collection->firstWhere('type', self::TYPE_CALL);
        $third = $collection->first(
            fn (self $contact) => ! in_array($contact->type, [self::TYPE_WHATSAPP, self::TYPE_CALL], true)
        );

        return compact('whatsapp', 'call', 'third');
    }
}
