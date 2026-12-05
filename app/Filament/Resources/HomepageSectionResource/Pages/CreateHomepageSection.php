<?php

namespace App\Filament\Resources\HomepageSectionResource\Pages;

use App\Filament\Resources\HomepageSectionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateHomepageSection extends CreateRecord
{
    protected static string $resource = HomepageSectionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        unset($data['manual_posts']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $manualPosts = $this->data['manual_posts'] ?? [];

        if ($this->record->content_source === 'manual') {
            HomepageSectionResource::syncManualPosts(
                $this->record,
                $manualPosts
            );
        }
    }
}