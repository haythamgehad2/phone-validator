<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phone Numbers</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 40px 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        h1 {
            font-size: 32px;
            font-weight: 600;
            color: #333;
            margin-bottom: 30px;
        }

        .filters {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            align-items: center;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .filter-group label {
            font-size: 14px;
            font-weight: 500;
            color: #555;
        }

        .filter-group select {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            min-width: 200px;
            cursor: pointer;
            background-color: white;
            transition: border-color 0.2s;
        }

        .filter-group select:hover {
            border-color: #999;
        }

        .filter-group select:focus {
            outline: none;
            border-color: #4CAF50;
        }

        .info-text {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #2196F3;
            font-size: 14px;
            margin-left: auto;
        }

        .info-icon {
            width: 24px;
            height: 24px;
            background-color: #2196F3;
            border-radius: 50%;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        thead {
            background-color: #f8f9fa;
        }

        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #dee2e6;
            font-size: 14px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e9ecef;
            color: #555;
            font-size: 14px;
        }

        tbody tr:hover {
            background-color: #f8f9fa;
        }

        .state-ok {
            color: #28a745;
            font-weight: 600;
        }

        .state-nok {
            color: #dc3545;
            font-weight: 600;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .pagination-button {
            padding: 10px 20px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background-color: white;
            color: #333;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .pagination-button:hover:not(.disabled) {
            background-color: #4CAF50;
            color: white;
            border-color: #4CAF50;
        }

        .pagination-button.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }

        .pagination-info {
            color: #666;
            font-size: 14px;
            padding: 0 15px;
        }

        .arrow {
            font-size: 18px;
        }

        .no-results {
            text-align: center;
            padding: 40px;
            color: #999;
            font-size: 16px;
        }

        @media (max-width: 768px) {
            .filters {
                flex-direction: column;
                align-items: stretch;
            }

            .info-text {
                margin-left: 0;
            }

            table {
                font-size: 12px;
            }

            th, td {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Phone numbers</h1>

        <form method="GET" action="{{ route('phone-numbers.index') }}" class="filters">
            <div class="filter-group">
                <label for="country">Select country</label>
                <select name="country" id="country" onchange="this.form.submit()">
                    <option value="">All Countries</option>
                    @foreach($availableCountries as $code => $name)
                        <option value="{{ $code }}" {{ $filters['country'] === $code ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group">
                <label for="state">Valid phone numbers</label>
                <select name="state" id="state" onchange="this.form.submit()">
                    <option value="">All</option>
                    <option value="valid" {{ $filters['state'] === 'valid' ? 'selected' : '' }}>Valid</option>
                    <option value="invalid" {{ $filters['state'] === 'invalid' ? 'selected' : '' }}>Invalid</option>
                </select>
            </div>

            <div class="info-text">
                <div class="info-icon">i</div>
                <span>Dropdown to filter valid / invalid phone numbers.</span>
            </div>
        </form>

        @if(count($customers) > 0)
            <table>
                <thead>
                    <tr>
                        <th>Country</th>
                        <th>State</th>
                        <th>Country code</th>
                        <th>Phone num.</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $customer)
                        <tr>
                            <td>{{ $customer->country ?? 'Unknown' }}</td>
                            <td class="{{ $customer->state === 'OK' ? 'state-ok' : 'state-nok' }}">
                                {{ $customer->state }}
                            </td>
                            <td>{{ $customer->country_code ?? 'N/A' }}</td>
                            <td>{{ $customer->phone }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination">
                @php
                    $prevUrl = $pagination['current_page'] > 1 
                        ? route('phone-numbers.index', array_merge(request()->query(), ['page' => $pagination['current_page'] - 1]))
                        : null;
                    $nextUrl = $pagination['current_page'] < $pagination['last_page']
                        ? route('phone-numbers.index', array_merge(request()->query(), ['page' => $pagination['current_page'] + 1]))
                        : null;
                @endphp

                @if($prevUrl)
                    <a href="{{ $prevUrl }}" class="pagination-button">
                        <span class="arrow">⟲</span> Prev
                    </a>
                @else
                    <span class="pagination-button disabled">
                        <span class="arrow">⟲</span> Prev
                    </span>
                @endif

                <span class="pagination-info">
                    Page {{ $pagination['current_page'] }} of {{ $pagination['last_page'] }}
                    ({{ $pagination['from'] }}-{{ $pagination['to'] }} of {{ $pagination['total'] }})
                </span>

                @if($nextUrl)
                    <a href="{{ $nextUrl }}" class="pagination-button">
                        Next <span class="arrow">⟳</span>
                    </a>
                @else
                    <span class="pagination-button disabled">
                        Next <span class="arrow">⟳</span>
                    </span>
                @endif
            </div>
        @else
            <div class="no-results">
                No phone numbers found matching your filters.
            </div>
        @endif
    </div>
</body>
</html>
