@extends('layouts.dash')
@section('dashcontent')
    <div class="container-scroller">
        @include('dashboard.temp.sidebar')
        <div class="container-fluid page-body-wrapper">
            @include('dashboard.temp.mainbar')
            <div class="main-panel">
                <div class="row row-sm">
                    <div class="col-xl-12">
                        <div class="card">
                            <div>
                                {{-- {{$doctor->section->name}} --}}

                                <Updateform :data="{{ json_encode($doctor) }}" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
