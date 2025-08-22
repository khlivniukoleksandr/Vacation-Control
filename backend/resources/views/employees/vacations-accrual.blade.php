@extends('layouts.app')

@section('content')
            <form method="POST" action="{{ route('vacations.accrual.store', $employee) }}">
                @csrf
                <div class="mb-3">
                    <label for="vacation_hours" class="form-label">Total number of hours</label>
                    <input type="number" step="0.000000000000001"
                     name="vacation_hours" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="added_at" class="form-label" required>Date of accrual</label>
                    <input type="date" name="added_at" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="comment" class="form-label">Comment</label>
                    <textarea name="comment" class="form-control" required></textarea>
                </div>
                <button type="submit" class="btn btn-success">Add</button>
            </form>
@endsection