<?php

namespace Modules\User\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\User\Database\Factories\AddressFactory;

class Address extends Model
{
    use HasFactory;
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'addressable_id',
        'addressable_type',
        'address_line_1',
        'address_line_2',
        'city',
        'state',
        'country',
        'zip_code',
    ];

    // protected static function newFactory(): AddressFactory
    // {
    //     // return AddressFactory::new();
    // }

    public function addressable()
    {
        return $this->morphTo();
    }
}
