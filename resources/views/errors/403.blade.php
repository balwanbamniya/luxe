<x-app-layout :title="'403 — Restricted Access | LUXE'" :robots="'noindex, nofollow'">
    <div class="max-w-xl mx-auto px-4 py-28 text-center space-y-6">
        <p class="eyebrow-luxe">Error 403</p>
        <h1 class="font-serif text-5xl font-light">Restricted Atelier Area</h1>
        <p class="text-xs sm:text-sm text-luxe-muted leading-relaxed">
            You do not have permission to view this private client or administrative resource.
        </p>
        <div class="pt-2 flex justify-center gap-4">
            <a href="{{ route('home') }}" class="btn-luxe">Return to Boutique</a>
        </div>
    </div>
</x-app-layout>
