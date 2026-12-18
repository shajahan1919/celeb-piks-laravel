<?php
namespace App\Filament\Pages\Auth;
use Filament\Pages\Auth\EditProfile;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Filament\Forms\Components\Component;
class MyProfile extends EditProfile
{
    public static function getLabel(): string { return 'My Profile'; }
    public function form(Form $form): Form
    {
        return $form->schema([
            $this->getNameFormComponent(),
            $this->getEmailFormComponent(),
            TextInput::make('current_password')->label('Current password')->password()->required()->rule('current_password:web')->dehydrated(false)->helperText('Confirm your current password to save changes.'),
            $this->getPasswordFormComponent()->rule(Password::min(12)),
            $this->getPasswordConfirmationFormComponent(),
        ]);
    }
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        if ($record->email !== $data['email']) $record->email_verified_at = null;
        if (isset($data['password'])) $record->remember_token = Str::random(60);
        $record->fill($data)->save();
        $this->data['current_password'] = null;
        return $record;
    }
}
