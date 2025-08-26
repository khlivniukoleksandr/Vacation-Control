@extends('app')


@section('content')
<section id="content">
        <div class="all-content">
    <div class=sidebar>
        @include('includes.sidebar')
    </div>

<a href="{{route('employees.index')}}" class="link">List employees</a>

</div>
</section>
@endsection