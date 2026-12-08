<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Surveys\Models\ClientSurvey;
use App\Domain\Surveys\Services\SurveySchemaBuilder;
use App\Filament\Resources\ClientSurveys\ClientSurveyResource;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class ClientSurveySummaryController extends Controller
{
    public function __invoke(ClientSurvey $survey): View
    {
        abort_unless(auth()->user()?->hasRole('super_admin'), 403);

        $survey->load(['template', 'prospectClient', 'creator']);

        $sections = SurveySchemaBuilder::formatSectionsForSummary($survey);
        $markdownSummary = SurveySchemaBuilder::buildMarkdownSummary($survey);

        return view('surveys.summary', [
            'survey' => $survey,
            'sections' => $sections,
            'markdownSummary' => $markdownSummary,
            'backUrl' => ClientSurveyResource::getUrl('index'),
        ]);
    }
}
