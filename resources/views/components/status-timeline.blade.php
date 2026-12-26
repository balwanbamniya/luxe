@props(['order'])

@php
    use App\Enums\OrderStatus;
    $stages = OrderStatus::timelineStages();
    $currentStatus = $order->status;
    $currentStep = $currentStatus->stepIndex();
@endphp

<div class="border border-luxe-border bg-white p-6 sm:p-8">
    <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-luxe-border">
        <div>
            <p class="eyebrow-luxe">Fulfillment Progress</p>
            <h3 class="mt-1 font-serif text-2xl font-normal">
                Status: {{ $currentStatus->label() }}
            </h3>
            <p class="mt-1 text-xs text-luxe-muted">{{ $currentStatus->description() }}</p>
        </div>

        @if ($order->tracking_number)
            <div class="bg-luxe-surface px-4 py-3 text-xs">
                <p class="text-[10px] uppercase tracking-[0.18em] text-luxe-muted">{{ $order->carrier_name ?? 'Atelier Courier' }}</p>
                <p class="mt-0.5 font-mono font-medium text-luxe-ink">{{ $order->tracking_number }}</p>
            </div>
        @endif
    </div>

    @if ($currentStatus === OrderStatus::Cancelled)
        <div class="mt-6 border border-rose-200 bg-rose-50/60 px-5 py-4 text-xs text-rose-900">
            This order was cancelled{{ $order->cancelled_at ? ' on ' . $order->cancelled_at->format('d M Y, H:i') : '' }}. If a payment was captured, a refund is initiated automatically to the source instrument.
        </div>
    @else
        <!-- 6-Step Horizontal / Vertical Responsive Progress Rail -->
        <div class="mt-8 grid grid-cols-1 sm:grid-cols-6 gap-4">
            @foreach ($stages as $stage)
                @php
                    $step = $stage->stepIndex();
                    $isCompleted = $currentStep >= $step;
                    $isCurrent = $currentStep === $step;
                @endphp
                <div class="relative flex sm:flex-col items-center sm:items-start gap-3 sm:gap-2">
                    <div class="flex items-center w-full">
                        <span class="w-7 h-7 shrink-0 flex items-center justify-center text-[11px] tabular-nums border transition-colors {{ $isCompleted ? 'bg-luxe-ink text-luxe-bg border-luxe-ink' : 'bg-luxe-bg text-luxe-muted border-luxe-border' }} {{ $isCurrent ? 'ring-2 ring-offset-2 ring-luxe-ink' : '' }}">
                            @if ($currentStep > $step)
                                ✓
                            @else
                                {{ $step }}
                            @endif
                        </span>
                        @if (! $loop->last)
                            <div class="hidden sm:block flex-1 h-px ml-2 {{ $currentStep > $step ? 'bg-luxe-ink' : 'bg-luxe-border' }}"></div>
                        @endif
                    </div>
                    <div>
                        <p class="text-[11px] uppercase tracking-[0.14em] {{ $isCompleted ? 'font-semibold text-luxe-ink' : 'text-luxe-muted' }}">
                            {{ $stage->label() }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if ($order->relationLoaded('statusHistories') && $order->statusHistories->isNotEmpty())
        <div class="mt-8 pt-6 border-t border-luxe-border">
            <p class="text-[10px] uppercase tracking-[0.2em] text-luxe-muted mb-4">Dispatch & Atelier Log</p>
            <ol class="space-y-3 text-xs">
                @foreach ($order->statusHistories->sortByDesc('created_at') as $entry)
                    <li class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 py-1.5 border-b border-luxe-border/50 last:border-none">
                        <div class="flex items-center gap-3">
                            <span class="inline-block w-1.5 h-1.5 bg-luxe-ink"></span>
                            <span class="font-medium uppercase tracking-wider text-[11px]">{{ $entry->status->label() }}</span>
                            @if ($entry->note)
                                <span class="text-luxe-muted">— {{ $entry->note }}</span>
                            @endif
                        </div>
                        <time class="text-[11px] text-luxe-muted tabular-nums">
                            {{ $entry->created_at?->format('d M Y · H:i') }}
                        </time>
                    </li>
                @endforeach
            </ol>
        </div>
    @endif
</div>
