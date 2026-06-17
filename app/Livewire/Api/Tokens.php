<?php

namespace App\Livewire\Api;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('API Tokens')]
class Tokens extends Component
{
    public string $tokenName = '';
    public ?string $newToken = null;

    protected function rules(): array
    {
        return ['tokenName' => 'required|string|max:255'];
    }

    public function createToken(): void
    {
        $this->validate();
        $token = Auth::user()->createToken($this->tokenName);
        $this->newToken = $token->plainTextToken;
        $this->tokenName = '';
    }

    public function revokeToken(int $tokenId): void
    {
        Auth::user()->tokens()->where('id', $tokenId)->delete();
        session()->flash('success', 'Token revoked.');
    }

    public function dismissToken(): void
    {
        $this->newToken = null;
    }

    public function render()
    {
        return view('livewire.api.tokens', [
            'tokens' => Auth::user()->tokens()->latest()->get(),
        ])->layout('layouts.app');
    }
}
