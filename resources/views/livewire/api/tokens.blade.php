<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">API Tokens</h1>
        <p class="text-sm text-gray-500 mt-1">Manage tokens for external API access</p>
    </div>

    <div class="mb-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Create New Token</h2>
        <form wire:submit="createToken" class="flex items-end gap-3">
            <div class="flex-1">
                <input wire:model="tokenName" type="text" placeholder="e.g. Mobile App, CI/CD" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                @error('tokenName') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="shrink-0 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 transition-colors">Generate</button>
        </form>

        @if ($newToken)
        <div class="mt-4 rounded-lg bg-yellow-50 border border-yellow-200 p-4">
            <p class="text-sm font-medium text-yellow-800">Copy this token now — it won't be shown again!</p>
            <div class="mt-2 flex items-center gap-2">
                <code class="block w-full rounded border border-yellow-300 bg-white px-3 py-2 text-sm font-mono break-all select-all">{{ $newToken }}</code>
                <button type="button" x-data @click="const t=$el.previousElementSibling.innerText; const ta=document.createElement('textarea'); ta.value=t; ta.style.position='fixed'; ta.style.opacity='0'; document.body.appendChild(ta); ta.select(); document.execCommand('copy'); document.body.removeChild(ta); $el.innerText='Copied!'; setTimeout(()=>$el.innerText='Copy',2000)" class="shrink-0 rounded-lg bg-yellow-600 px-3 py-2 text-xs font-semibold text-white hover:bg-yellow-500 transition-colors">Copy</button>
            </div>
            <button wire:click="dismissToken" class="mt-2 text-xs text-yellow-700 hover:text-yellow-900">Dismiss</button>
        </div>
        @endif
    </div>

    <div class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr><th class="px-4 py-3 text-left font-semibold text-gray-500">Name</th><th class="px-4 py-3 text-left font-semibold text-gray-500">Created</th><th class="px-4 py-3 text-left font-semibold text-gray-500">Last Used</th><th class="px-4 py-3 text-right font-semibold text-gray-500">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($tokens as $token)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium text-gray-900">{{ $token->name }}</td>
                    <td class="px-4 py-3 text-gray-700">{{ $token->created_at->format('M d, Y H:i') }}</td>
                    <td class="px-4 py-3 text-gray-700">{{ $token->last_used_at?->diffForHumans() ?? 'Never' }}</td>
                    <td class="px-4 py-3 text-right">
                        <button wire:click="revokeToken({{ $token->id }})" wire:confirm="Revoke this token?" class="text-red-600 hover:text-red-500 font-medium">Revoke</button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-4 py-12 text-center text-gray-500">No API tokens yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-sm font-semibold text-gray-900 mb-3">How to Use</h2>
        <div class="text-sm text-gray-600 space-y-2">
            <p>1. Create a token with a name (e.g. "Mobile App")</p>
            <p>2. Copy the token (shown only once)</p>
            <p>3. Use it in API requests:</p>
            <pre class="mt-2 rounded-lg bg-gray-50 p-3 text-xs font-mono">curl http://kominfo-latihan.test/api/v1/employees -H "Authorization: Bearer YOUR_TOKEN" -H "Accept: application/json"</pre>
        </div>
    </div>
</div>
