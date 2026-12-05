<?php

namespace App\Filament\Resources\HomepageSectionResource\Pages;

use App\Filament\Resources\HomepageSectionResource;
use Filament\Resources\Pages\EditRecord;

class EditHomepageSection extends EditRecord
{
    protected static string $resource = HomepageSectionResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['manual_posts'] = $this->record
            ->items()
            ->orderBy('sort_order')
            ->get()
            ->map(function ($item) {
                return [
                    'post_id' => $item->post_id,
                    'sort_order' => $item->sort_order,
                ];
            })
            ->values()
            ->toArray();

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        unset($data['manual_posts']);

        return $data;
    }

    protected function afterSave(): void
    {
        if ($this->record->content_source === 'manual') {
            HomepageSectionResource::syncManualPosts(
                $this->record,
                $this->data['manual_posts'] ?? []
            );
        } else {
            $this->record->items()->delete();
        }
    }
}