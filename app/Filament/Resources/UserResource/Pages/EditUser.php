<?php
namespace App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource;
use App\Models\User;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;
    protected function mutateFormDataBeforeFill(array $data): array
    {
        unset($data['password']);
        $data['role_id'] = $this->record->roles()->first()?->id;
        return $data;
    }
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data) {
            $user = User::query()->lockForUpdate()->findOrFail($record->getKey());
            abort_unless(UserResource::canEdit($user), 403);
            $role = UserResource::resolveAssignableRole($data['role_id']);
            unset($data['role_id']);
            if ($user->email !== $data['email']) $user->email_verified_at = null;
            if (isset($data['password']) || $data['status'] !== 'active') $user->remember_token = Str::random(60);
            $user->fill($data)->save();
            $user->syncRoles([$role]);
            return $user;
        });
    }
}
