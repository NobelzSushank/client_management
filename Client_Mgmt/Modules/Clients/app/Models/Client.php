<?php

namespace Modules\Clients\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Modules\Core\Traits\CascadeDeletes;
use Modules\User\Models\Address;
use Modules\User\Models\User;

// use Modules\Clients\Database\Factories\ClientFactory;

class Client extends Model
{
    use HasFactory;
    use HasUuids;
    use CascadeDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'id',
        'staff_id',
        'pc_suffix',
        'pc_firstname',
        'pc_lastname',
        'company',
        'email',
        'phone_no',
        'website',
        'remarks',
        'is_duplicate',
    ];

    public const SEARCHABLE = [
        'staff_id',
        'pc_suffix',
        'pc_firstname',
        'pc_lastname',
        'company',
        'email',
        'phone_no',
        'website',
        'remarks',
        'is_duplicate',
    ];


    protected function casts(): array
    {
        return [
            'is_duplicate' => 'boolean'
        ];
    }

    protected array $cascadeDeletes = ['address'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function address(): MorphOne
    {
        return $this->morphOne(Address::class, 'addressable');
    }

    public static function isDuplicate($company_name, $email, $phone_number): bool
    {
        return self::where('company', $company_name)
            ->where('email', $email)
            ->where('phone_no', $phone_number)
            ->exists();
    }
}
