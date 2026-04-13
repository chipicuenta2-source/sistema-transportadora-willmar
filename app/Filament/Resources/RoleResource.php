<?php
namespace App\Filament\Resources;
use BezhanSalleh\FilamentShield\Resources\RoleResource as ShieldRoleResource;
class RoleResource extends ShieldRoleResource
{
    public static function canAccess(): bool
    {
        return !auth()->user()?->hasRole('Bodeguero');
    }
    public static function shouldRegisterNavigation(): bool
    {
        return !auth()->user()?->hasRole('Bodeguero');
    }
    public static function canViewAny(): bool
    {
        return !auth()->user()?->hasRole('Bodeguero');
    }
}


