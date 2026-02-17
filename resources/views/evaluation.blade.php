<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Evaluation System - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Instrument Sans', system-ui, sans-serif;
            background: linear-gradient(135deg, #1e3a5f 0%, #0f172a 100%);
            min-height: 100vh;
            padding: 2rem;
            color: #f8fafc;
        }
        .container {
            max-width: 480px;
            margin: 0 auto;
        }
        h1 {
            font-size: 1.75rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: #fff;
        }
        .card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.375rem;
            color: #94a3b8;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 0.625rem 0.875rem;
            font-size: 1rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            background: rgba(0, 0, 0, 0.2);
            color: #fff;
        }
        input:focus {
            outline: none;
            border-color: #38bdf8;
        }
        input::placeholder {
            color: rgba(148, 163, 184, 0.6);
        }
        button {
            width: 100%;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            background: #38bdf8;
            color: #0f172a;
            cursor: pointer;
            margin-top: 0.5rem;
        }
        button:hover {
            background: #7dd3fc;
        }
        .result-card {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        .result-row {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .result-row:last-child { border-bottom: none; }
        .result-label { color: #94a3b8; }
        .result-value { font-weight: 600; }
        .pass { color: #4ade80; }
        .fail { color: #f87171; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Student Evaluation System</h1>

        <div class="card">
            <form method="GET" action="/evaluation">
                <div class="form-group">
                    <label for="name">Student Name</label>
                    <input type="text" id="name" name="name" placeholder="e.g. Maria Lopez"
                        value="{{ request('name', '') }}">
                </div>
                <div class="form-group">
                    <label for="prelim">Prelim Grade</label>
                    <input type="number" id="prelim" name="prelim" placeholder="0-100" min="0" max="100" step="0.01"
                        value="{{ request('prelim', '') }}">
                </div>
                <div class="form-group">
                    <label for="midterm">Midterm Grade</label>
                    <input type="number" id="midterm" name="midterm" placeholder="0-100" min="0" max="100" step="0.01"
                        value="{{ request('midterm', '') }}">
                </div>
                <div class="form-group">
                    <label for="final">Final Grade</label>
                    <input type="number" id="final" name="final" placeholder="0-100" min="0" max="100" step="0.01"
                        value="{{ request('final', '') }}">
                </div>
                <button type="submit">Evaluate</button>
            </form>
        </div>

        @php
            $name = request('name');
            $prelim = request('prelim') !== '' && request('prelim') !== null ? (float) request('prelim') : null;
            $midterm = request('midterm') !== '' && request('midterm') !== null ? (float) request('midterm') : null;
            $final = request('final') !== '' && request('final') !== null ? (float) request('final') : null;

            $hasGrades = $prelim !== null && $midterm !== null && $final !== null;
        @endphp

        @if ($hasGrades)
            @php
                $average = round(($prelim + $midterm + $final) / 3, 2);

                if ($average >= 90) { $letterGrade = 'A'; }
                elseif ($average >= 80) { $letterGrade = 'B'; }
                elseif ($average >= 70) { $letterGrade = 'C'; }
                elseif ($average >= 60) { $letterGrade = 'D'; }
                else { $letterGrade = 'F'; }

                $remarks = $average >= 75 ? 'Passed' : 'Failed';

                if ($average >= 98) { $award = 'With Highest Honors'; }
                elseif ($average >= 95) { $award = 'With High Honors'; }
                elseif ($average >= 90) { $award = 'With Honors'; }
                else { $award = 'No Award'; }
            @endphp

            <div class="card result-card">
                <h2 style="margin-bottom: 1rem; font-size: 1.25rem;">Evaluation Results</h2>
                @if ($name)
                    <div class="result-row">
                        <span class="result-label">Student Name</span>
                        <span class="result-value">{{ $name }}</span>
                    </div>
                @endif
                <div class="result-row">
                    <span class="result-label">Average</span>
                    <span class="result-value">{{ number_format($average, 2) }}</span>
                </div>
                <div class="result-row">
                    <span class="result-label">Letter Grade</span>
                    <span class="result-value">{{ $letterGrade }}</span>
                </div>
                <div class="result-row">
                    <span class="result-label">Remarks</span>
                    <span class="result-value {{ $average >= 75 ? 'pass' : 'fail' }}">{{ $remarks }}</span>
                </div>
                <div class="result-row">
                    <span class="result-label">Award</span>
                    <span class="result-value">{{ $award }}</span>
                </div>
            </div>
        @endif
    </div>
</body>
</html>
