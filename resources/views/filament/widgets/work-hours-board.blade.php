<?php

declare(strict_types=1);

?>
{{-- Settimana di chi e' collegato: un giorno per riga, con le timbrature vere. Il pannello non ha un tema Tailwind,
     quindi stile inline. Niente ore «da contratto»: l'app non conosce il contratto e scriverle sarebbe inventarle. --}}
<x-filament::widget>
    <x-filament::section>
        <x-slot name="heading">
            {{ __('employee::work_hours_board.week', ['from' => $weekStart->translatedFormat('j F'), 'to' => $weekEnd->translatedFormat('j F Y')]) }}
        </x-slot>
        <x-slot name="afterHeader">
            <div style="display:flex;gap:.75rem;">
            <x-filament::icon-button color="gray" icon="heroicon-o-chevron-left" wire:click="previousWeek" :label="__('employee::work_hours_board.previous')" />
            <x-filament::icon-button color="gray" icon="heroicon-o-chevron-right" wire:click="nextWeek" :label="__('employee::work_hours_board.next')" />
            </div>
        </x-slot>

        <div style="overflow-x:auto;" tabindex="0" role="region" aria-label="{{ __('employee::work_hours_board.caption') }}">
            <table style="width:100%;border-collapse:collapse;text-align:left;">
                <thead>
                    <tr>
                        @foreach (['day', 'punches', 'worked'] as $column)
                            <th scope="col" style="padding:.5rem .75rem .5rem 0;">{{ __('employee::work_hours_board.columns.'.$column.'.label') }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($weekData as $date => $day)
                        <tr style="border-top:1px solid color-mix(in srgb, currentColor 15%, transparent);{{ $day['isToday'] ? 'font-weight:700;' : '' }}">
                            <td style="padding:.625rem .75rem .625rem 0;white-space:nowrap;">
                                {{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('l j') }}
                            </td>
                            <td style="padding:.625rem .75rem .625rem 0;">
                                @forelse ($day['sessions'] as $session)
                                    <div>{{ $session['start'] ?? '?' }} - {{ ($session['end'] ?? null) ?: __('employee::work_hours_board.open') }}</div>
                                @empty
                                    <span aria-hidden="true">—</span>
                                @endforelse
                            </td>
                            <td style="padding:.625rem 0;white-space:nowrap;">
                                {{ $day['totalHours'] > 0 ? $this->formatMinutesToHours((int) round($day['totalHours'] * 60)) : '—' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-filament::section>
</x-filament::widget>
