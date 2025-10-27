<?php

namespace Modules\Clients\Http\Controllers;

use App\Imports\ClientImport;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Core\Http\Controllers\BaseController;

class ClientImportController extends BaseController
{
    public function __construct()
    {
        $this->modelName = "Client";
    }

    /**
     * Display a listing of the resource.
     */
    public function upload(Request $request)
    {
        try {
            $request->validate([
                'file' => 'required|mimes:csv,txt,xlsx,xls|max:10240',
            ]);

            $path = $request->file('file')->store('imports');
            Excel::queueImport(new ClientImport(Auth::user()->id), $request->file('file'));

        } catch (\Exception $exception) {
            return $this->handleException($exception);
        }

        return $this->successResponse(
            message: $this->lang(
                key:'uploading',
                module: 'clients::app'
            ),
            responseCode: Response::HTTP_CREATED
        );
    }

    
}
