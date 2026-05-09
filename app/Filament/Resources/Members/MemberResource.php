<?php

namespace App\Filament\Resources\Members;

use App\Filament\Resources\Members\Pages\AttendEvent; // ✅ AJOUTÉ
use App\Filament\Resources\Members\Pages\CreateMember;
use App\Filament\Resources\Members\Pages\EditMember;
use App\Filament\Resources\Members\Pages\ListMembers;
use App\Filament\Resources\Members\Pages\ViewMember;
use App\Filament\Resources\Members\Schemas\MemberForm;
use App\Filament\Resources\Members\Tables\MembersTable;
use App\Models\Member;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use BackedEnum;
use Illuminate\Database\Eloquent\Builder;

class MemberResource extends Resource
{
    protected static ?string $model = Member::class;
public static function canAccess(): bool
{
    return auth()->check() && auth()->user()->hasAnyRole([
        'superadmin',
        'admin',
    ]);
}
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Members';

    public static function form(Schema $schema): Schema
    {
        return MemberForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MembersTable::configure($table);
    }

    /** * UNE SEULE MÉTHODE getPages() ICI
     */
    public static function getPages(): array
    {
        return [
            'index' => ListMembers::route('/'),
            'create' => CreateMember::route('/create'),
            'edit' => EditMember::route('/{record}/edit'),
            'view' => ViewMember::route('/{record}'),
            // Route pour ton interface de présence (appel)
            'attend' => AttendEvent::route('/{record}/attend'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if ($departmentId = request()->get('department')) {
            $query->where('department_id', $departmentId);
        }

        if ($gdmId = request()->get('gdm')) {
            $query->where('gdm_id', $gdmId);
        }

        return $query;
    }
}
