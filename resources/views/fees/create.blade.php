@extends('layouts.app')

@section('content')
    \<div class="container borderd" style="box-shadow: 1px 2px 10px; padding: 25px;">

        ```
        <h1 class="text-center">Course Fees</h1>

        @foreach ($errors->all() as $e)
            <div class="alert alert-danger">{{ $e }}</div>
        @endforeach

        @if (session('grt'))
            <div class="alert alert-success">{{ session('grt') }}</div>
        @endif

        <form method="POST" action="{{ url('/fees') }}">
            @csrf

            <input type="hidden" name="student_course_id" value="{{ $scinfo->id }}">
            <input type="hidden" name="student_id" value="{{ $scinfo->student_id }}">
            <input type="hidden" name="name" value="{{ $scinfo->name }}">

            <div class="mb-3">
                <h4>
                    <label style="color: #960dad">Course Name:</label>
                </h4>

                <input type="text" class="form-control" readonly value="{{ $scinfo->name }}">
            </div>

            <div class="mb-3">
                <h4>
                    <label style="color: #960dad">Course Fees:</label>
                </h4>

                <input type="number" class="form-control" readonly value="{{ $scinfo->fees }}">
            </div>

            <div class="mb-3">
                <h4>
                    <label style="color: #960dad">Discount:</label>
                </h4>

                <input type="number" class="form-control" readonly value="{{ $scinfo->discount }}">
            </div>

            <div class="mb-3">
                <h4>
                    <label style="color: #960dad">Final Fees:</label>
                </h4>

                <input type="number" class="form-control" id="finalprice" readonly value="{{ $scinfo->finalprice }}">
            </div>

            @php
                $feestobesubmitted = (float) $scinfo->finalprice;
            @endphp

            @foreach ($scinfo->submittedFees as $feesinfo)
                @php
                    $feestobesubmitted -= (float) $feesinfo->fees;
                @endphp

                <div class="mb-3">
                    <label>Submitted Fees ({{ $feesinfo->dateofsubmit }})</label>

                    <input type="number" class="form-control" readonly value="{{ $feesinfo->fees }}">
                </div>
            @endforeach

            <div class="mb-3">
                <label>Deposit Amount:</label>

                <input type="number" class="form-control" placeholder="Enter Deposit Amount" id="dp" name="fees"
                    min="1" max="{{ max(0, $feestobesubmitted) }}" required>
            </div>

            <div class="mb-3">
                <label>Due Fees:</label>

                <input type="number" id="df" class="form-control" readonly
                    value="{{ max(0, $feestobesubmitted) }}">
            </div>

            <div class="mb-3">
                <label>Date Of Fees Submit:</label>

                <input type="date" class="form-control" name="dateofsubmit" value="{{ date('Y-m-d') }}" required>
            </div>

            <div class="mb-3 text-center">
                <button type="submit" class="button-73">
                    SAVE
                </button>
            </div>

        </form>
        ```

        \
    </div>

    \
    <script>
        const depositInput = document.getElementById('dp');
        const dueInput = document.getElementById('df');
        const remainingFees = Number(dueInput.value);
        depositInput.addEventListener('input', function() {
            let deposit = Number(this.value) || 0;
            dueInput.value = Math.max(0, remainingFees - deposit);
        });\
    </script>

    \<style>
        .button-73 {
            appearance: none;
            background-color: #FFFFFF;
            border-radius: 40em;
            border-style: none;
            box-shadow: #ADCFFF 0 -12px 6px inset;
            box-sizing: border-box;
            color: #000000;
            cursor: pointer;
            display: inline-block;
            font-family: -apple-system, sans-serif;
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: -.24px;
            padding: 1rem 1.3rem;
            text-align: center;
            transition: all .15s;
        }

        .button-73\:hover {
            background-color: #FFC229;
            box-shadow: #FF6314 0 -6px 8px inset;
            transform: scale(1.05);
        }

        h1 {
            font-size: 60px;
            font-weight: 600;
            font-family: 'Roboto', sans-serif;
            color: #b393d3;
            text-transform: uppercase;
            text-shadow: 1px 1px 0px #957dad, 1px 2px 0px #957dad, 1px 3px 0px #957dad;
        }

        \
    </style>
@endsection
