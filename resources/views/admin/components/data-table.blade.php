@props([
    'headers' => [], // Array of column headers
    'rows' => [], // Array of row data
    'actions' => true, // Whether to show actions column
    'emptyMessage' => 'No records found',
])

<div class="table-responsive">

    <table class="table table-dark table-hover align-middle">

        <thead>

            <tr>

                @foreach($headers as $header)

                <th>{{ $header }}</th>

                @endforeach

                @if($actions)

                <th>Actions</th>

                @endif

            </tr>

        </thead>

        <tbody>

            @forelse($rows as $row)

            <tr>

                @foreach($row as $cell)

                <td>{{ $cell }}</td>

                @endforeach

                @if($actions)

                <td>{{ $actionsSlot ?? '' }}</td>

                @endif

            </tr>

            @empty

            <tr>

                <td colspan="{{ count($headers) + ($actions ? 1 : 0) }}"
                    class="text-center py-5 text-secondary">

                    {{ $emptyMessage }}

                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

</div>