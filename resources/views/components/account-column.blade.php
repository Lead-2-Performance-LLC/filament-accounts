@php
    $account = \TomatoPHP\FilamentAccounts\Facades\FilamentAccountsHelpers::loadAccountModelClass()::find($getState());
    $tenant = \Filament\Facades\Filament::getTenant()?->id;
    $panel = \Filament\Facades\Filament::getCurrentPanel()->getId() ?? null;
    if ($account) {
        $url = $tenant
            ? \TomatoPHP\FilamentAccounts\Facades\FilamentAccountsHelpers::loadAccountResourceClass()::getUrl('edit', [
                'tenant' => $tenant,
                'record' => $account->id,
            ])
            : \TomatoPHP\FilamentAccounts\Facades\FilamentAccountsHelpers::loadAccountResourceClass()::getUrl('edit', [
                'record' => $account->id,
            ]);
    } else {
        $url = null;
    }

@endphp

@if ($account)
    <a href="{{ $url }}" class="flex justify-start gap-2 py-4">
        <div class="flex flex-col items-center justify-center">
            <x-filament::avatar :src="$account->getFilamentAvatarUrl()?: 'https://ui-avatars.com/api/?name='.$account->name.'&color=FFFFFF&background=020617'" :alt="$account->name" />
        </div>
        <div class="flex flex-col">
            <div class="font-medium text-md">
                {{ $account->name }}
            </div>
            <div class="text-xs text-gray-400">
                {{ $account->loginBy === 'email' ? $account->email : $account->phone }}
            </div>
        </div>
    </a>
@else
    <div>
        <div class="font-medium text-md">
            {{ 'N/A' }}
        </div>
    </div>
@endif
