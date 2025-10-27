<?php

namespace App\Imports;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Validation\Rules\Enum;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Modules\Clients\Enums\SalutationEnum;
use Modules\Clients\Models\Client;
use Illuminate\Support\Str;

class ClientImport implements
    ToModel,
    WithHeadingRow,
    WithBatchInserts,
    WithValidation,
    SkipsOnFailure,
    ShouldQueue ,
    WithChunkReading
{
    use Importable, SkipsFailures;

    protected string $staffId;

    public function __construct(string $staffId)
    {
        $this->staffId = $staffId;
    }


    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        
        $isDuplicate = Client::isDuplicate(
            $row['company_name'],
            $row['email'],
            $row['phone_number']
        );

        return new Client([
            'id' => Str::uuid(),
            'staff_id' => $this->staffId,
            'company' => $row['company_name'],
            'email' => $row['email'],
            'phone_no' => $row['phone_number'],
            'pc_suffix' => $row['pc_suffix'],
            'pc_firstname' => $row['pc_firstname'],
            'pc_lastname' => $row['pc_lastname'],
            'website' => $row['website'],
            'remarks' => $row['remarks'],
            'is_duplicate' => $isDuplicate
        ]);
    }

    public function rules(): array
    {
        return [
            '*.company_name' => 'required|string|min:2|max:255',
            '*.email' => 'required|email|max:255',
            '*.phone_number' => 'required|min:7|max:15',
            '*.pc_suffix' => [
                'required',
                new Enum(SalutationEnum::class)
            ],
            '*.pc_firstname' => 'required|min:2|max:255',
            '*.pc_lastname' => 'required|min:2|max:255',
            '*.website' => 'sometimes|nullable|url|max:255',
            '*.remarks' => 'sometimes|nullable|max:10000',
        ];
    }

    public function batchSize(): int
    {
        return 500;
    }

    public function chunkSize(): int
    {
        return 500;
    }

}
