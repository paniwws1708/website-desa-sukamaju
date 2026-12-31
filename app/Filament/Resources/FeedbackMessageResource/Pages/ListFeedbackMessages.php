<?php

namespace App\Filament\Resources\FeedbackMessageResource\Pages;

use App\Filament\Resources\FeedbackMessageResource;
use Filament\Resources\Pages\ListRecords;

class ListFeedbackMessages extends ListRecords
{
    protected static string $resource = FeedbackMessageResource::class;
}
