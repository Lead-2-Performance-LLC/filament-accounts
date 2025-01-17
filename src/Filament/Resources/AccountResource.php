<?php

namespace TomatoPHP\FilamentAccounts\Filament\Resources;

use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;


class AccountResource extends Resource
{
    protected static ?string $navigationIcon = 'heroicon-o-user-circle';

    protected static bool $softDelete = true;

    protected static ?int $navigationSort = 1;

    /**
     * @return string|null
     */
    public static function getModel(): string
    {
        return  \TomatoPHP\FilamentAccounts\Facades\FilamentAccountsHelpers::loadAccountModelClass();
    }

    public static function getNavigationGroup(): ?string
    {
        return trans('filament-accounts::messages.group');
    }

    public static function getNavigationLabel(): string
    {
        return trans('filament-accounts::messages.accounts.label');
    }

    public static function getPluralLabel(): ?string
    {
        return trans('filament-accounts::messages.accounts.label');
    }

    public static function getLabel(): ?string
    {
        return trans('filament-accounts::messages.accounts.single');
    }

    public static function form(Form $form): Form
    {
        return \TomatoPHP\FilamentAccounts\Facades\FilamentAccountsHelpers::loadAccountFormResourceClass()::make($form);
    }

    public static function table(Table $table): Table
    {
        return \TomatoPHP\FilamentAccounts\Facades\FilamentAccountsHelpers::loadAccountTableResourceClass()::make($table);
    }

    public static function getRelations(): array
    {
        return \TomatoPHP\FilamentAccounts\Facades\FilamentAccountsHelpers::loadAccountRelationsResourceClass()::get();
    }

    public static function getPages(): array
    {
        return  \TomatoPHP\FilamentAccounts\Facades\FilamentAccountsHelpers::loadAccountPagesResourceClass()::routes();
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
