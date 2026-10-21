<?php

namespace App\Http\Controllers;

use App\Services\FenaOpenBankingService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use UnexpectedValueException;

class FenaWebhookController extends Controller
{
    public function __construct(private FenaOpenBankingService $fena) {}

    public function __invoke(Request $request): Response
    {
        if (! $this->fena->isConfigured()) {
            return response('Fena is not configured.', 503);
        }

        try {
            $this->fena->handleWebhook($request);
        } catch (UnexpectedValueException $e) {
            return response($e->getMessage(), 400);
        }

        return response('ok', 200);
    }
}
