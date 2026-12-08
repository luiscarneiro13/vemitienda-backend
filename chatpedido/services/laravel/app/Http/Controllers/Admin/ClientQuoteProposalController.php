<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Surveys\Models\ClientQuote;
use App\Domain\Surveys\Services\SurveyQuoteCalculator;
use App\Filament\Resources\ClientQuotes\ClientQuoteResource;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class ClientQuoteProposalController extends Controller
{
    public function __invoke(ClientQuote $quote): View
    {
        abort_unless(auth()->user()?->hasRole('super_admin'), 403);

        $quote->load(['survey.template', 'prospectClient', 'creator']);

        return view('surveys.quote-proposal', [
            'quote' => $quote,
            'whatsappText' => SurveyQuoteCalculator::buildWhatsappText($quote),
            'backUrl' => ClientQuoteResource::getUrl('edit', ['record' => $quote]),
        ]);
    }
}
