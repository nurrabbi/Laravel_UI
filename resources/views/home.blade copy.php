@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                   Hello, {{ Auth::user()->name }}! {{ __('You are logged in!') }} <br>
                   @canany(['is_admin','is_staff','is_user'])
                       Your role is {{ Auth::user()->role }}. <br>
                       @can('is_user')
                           You can not access settings or update you passowrd.
                       @endcan
                   @endcanany
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
