@props([
    'action',
    'label' => 'Hapus',
    'title' => 'Konfirmasi penghapusan',
    'message' => 'Data yang dihapus tidak dapat dibatalkan. Lanjutkan?',
])

<div x-data="{ confirming: false }" x-id="['confirm-delete-title']" class="inline-block" @keydown.escape.window="confirming = false">
    <button type="button" @click="confirming = true"
            class="min-h-9 px-3 rounded border border-error/40 text-error text-sm font-semibold hover:bg-error-container/40">
        {{ $label }}
    </button>

    <div x-show="confirming" x-cloak role="dialog" aria-modal="true" :aria-labelledby="$id('confirm-delete-title')"
         class="fixed inset-0 z-50 bg-inverse-surface/60 flex items-center justify-center p-4"
         @click.self="confirming = false">
        <div class="w-full max-w-md rounded-lg bg-surface-lowest border border-outline-variant p-6 flex flex-col gap-4 shadow-xl">
            <h2 :id="$id('confirm-delete-title')" class="text-lg font-semibold">{{ $title }}</h2>
            <p class="text-sm text-on-surface-variant">{{ $message }}</p>
            <div class="flex flex-wrap justify-end gap-2 pt-2">
                <button type="button" @click="confirming = false"
                        class="min-h-10 px-4 rounded border border-outline-variant text-sm font-semibold text-on-surface hover:bg-surface-low">
                    Batal
                </button>
                <form method="POST" action="{{ $action }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="min-h-10 px-4 rounded bg-error text-on-primary text-sm font-semibold hover:opacity-90">
                        Ya, hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
