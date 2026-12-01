{{--
    Several leaders agree on the organization values or the brand base
    (08 · 8.6): who approved what is there now. Any change asks everyone again.
    rows: list<array{name: string, approved: bool, you: bool}>
--}}
@props(['rows', 'help'])

<x-ui.card padding="sm" class="flex flex-col gap-2" aria-labelledby="consensus-title">
    <h2 id="consensus-title" class="font-semibold">{{ __('diagnosis.consensus.title') }}</h2>
    <p class="text-sm text-grey-700">{{ $help }}</p>
    <ul class="flex flex-col gap-1">
        @foreach ($rows as $row)
            <li @class(['flex items-start gap-2', 'text-grey-700' => ! $row['approved']])>
                <x-megis.icon :name="$row['approved'] ? 'check' : 'close'" :class="$row['approved'] ? 'mt-1 text-green' : 'mt-1'" />
                <span>{{ $row['you'] ? __('diagnosis.consensus.you', ['name' => $row['name']]) : $row['name'] }} · {{ __($row['approved'] ? 'diagnosis.consensus.approved' : 'diagnosis.consensus.pending') }}</span>
            </li>
        @endforeach
    </ul>
</x-ui.card>
