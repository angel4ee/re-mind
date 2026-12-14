@php
    $minutes = (int) config('session.lifetime');
    $rows = [
        [config('session.cookie'), 'first', __('cookies.table.session.purpose'), __('cookies.table.session.duration', ['minutes' => $minutes]), 'necessary'],
        ['XSRF-TOKEN', 'first', __('cookies.table.xsrf.purpose'), __('cookies.table.xsrf.duration', ['minutes' => $minutes]), 'necessary'],
    ];

    if (config('analytics.measurement_id')) {
        $rows[] = ['remind_consent', 'first', __('cookies.table.consent.purpose'), __('cookies.table.consent.duration'), 'preferences'];
        $rows[] = ['_ga', 'third', __('cookies.table.ga.purpose'), __('cookies.table.ga.duration'), 'analytics', __('cookies.table.ga.provider')];
        $rows[] = ['_ga_'.preg_replace('/^G-/', '', (string) config('analytics.measurement_id')), 'third', __('cookies.table.ga_id.purpose'), __('cookies.table.ga_id.duration'), 'analytics', __('cookies.table.ga.provider')];
    }
@endphp
<div class="mt-6">
    <h3 class="font-[family-name:var(--font-heading)] text-lg font-medium mb-2">{{ __('cookies.table.title') }}</h3>
    <p class="mb-4">{{ __('cookies.table.intro') }}</p>
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-sm">
            <thead>
                <tr class="border-b-2 border-black">
                    @foreach (['name', 'provider', 'purpose', 'duration', 'category'] as $col)
                        <th scope="col" class="py-2 pr-4 font-semibold">{{ __('cookies.table.columns.'.$col) }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $row)
                    <tr class="border-b border-gray-300 align-top">
                        <th scope="row" class="py-2 pr-4 font-mono font-normal">{{ $row[0] }}</th>
                        <td class="py-2 pr-4">{{ isset($row[5]) ? $row[5].' · ' : '' }}{{ __('cookies.table.'.$row[1].'_party') }}</td>
                        <td class="py-2 pr-4">{{ $row[2] }}</td>
                        <td class="py-2 pr-4">{{ $row[3] }}</td>
                        <td class="py-2">{{ __('cookies.table.cat_'.$row[4]) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <h3 class="font-[family-name:var(--font-heading)] text-lg font-medium mt-8 mb-2">{{ __('cookies.table.external_title') }}</h3>
    <ul class="list-disc pl-6 space-y-1 mb-4">
        @foreach (__('cookies.table.external') as $point)
            <li>{{ $point }}</li>
        @endforeach
    </ul>
</div>
