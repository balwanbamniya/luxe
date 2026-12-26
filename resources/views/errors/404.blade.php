<x-app-layout :title="'404 — Page Not Found | LUXE'" :robots="'noindex, nofollow'">
    <div class="max-w-xl mx-auto px-4 py-28 text-center space-y-6">
        <p class="eyebrow-luxe">Error 404</p>
        <h1 class="font-serif text-5xl font-light">Piece Not Found</h1>
        <p class="text-xs sm:text-sm text-luxe-muted leading-relaxed">
            The silhouette or editorial page you requested may have been archived or moved to a seasonal collection.
        </p>
        <div class="pt-2 flex justify-center gap-4">
            <a href="{{ route('shop.index') }}" class="btn-luxe">Explore Collections</a>
            <a href="{{ route('home') }}" class="btn-luxe-outline">Return Home</a>
        </div>
    </div>
</x-app-layout>
