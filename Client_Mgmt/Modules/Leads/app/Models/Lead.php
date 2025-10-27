<?php

namespace Modules\Leads\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Modules\Core\Traits\CascadeDeletes;
use Modules\User\Models\Address;
use Modules\User\Models\User;

class Lead extends Model
{
    use HasFactory;
    use HasUuids;
    use CascadeDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'staff_id',
        'pc_suffix',
        'pc_firstname',
        'pc_lastname',
        'company',
        'email',
        'phone_no',
        'website',
        'source',
        'status',
        'remarks',
    ];

    protected array $cascadeDeletes = ['address'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function address(): MorphOne
    {
        return $this->morphOne(Address::class, 'addressable');
    }
}
