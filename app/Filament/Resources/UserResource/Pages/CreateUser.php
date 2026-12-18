<?php
namespace App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
    protected function handleRecordCreation(array $data): Model
    {
        abort_unless(UserResource::canCreate(), 403);
        return DB::transaction(function () use ($data) {
            $role = UserResource::resolveAssignableRole($data['role_id']);
            unset($data['role_id']);
            $user = User::create($data);
            $user->syncRoles([$role]);
            return $user;
        });
    }
}
