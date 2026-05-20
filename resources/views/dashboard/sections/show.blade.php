@extends('layouts.dash')
@section('dashcontent')
    <div class="container-scroller">

        @include('dashboard.temp.sidebar')
        <div class="container-fluid page-body-wrapper">
            @include('dashboard.temp.mainbar')
            <div class="main-panel">
                {{-- <a href="{{ route('index') }}">my_website</a> --}}
                <div class="row row-sm">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-header pb-0">
                                <div class="d-flex justify-content-between">
                                    {{-- <button type="button" class="btn btn-primary" data-toggle="modal"
                                        data-target="#add">
                                        {{__('translation.add_section')}}
                                    </button> --}}
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">

                                    <div style="font-size: 30px;font-weight: 600;">

                                        {{ $section_data->name}}
                                    </div>
                                    <table class="table text-md-nowrap" id="example2">
                                        <thead>
                                            <tr>
                                                <th class="wd-15p border-bottom-0">
                                                    {{ trans('translation.section_description') }}
                                                </th>
                                                <th class="wd-20p border-bottom-0">{{ trans('translation.patients') }}</th>
                                                <th class="wd-20p border-bottom-0">{{ trans('translation.doctors') }}</th>
                                                <th class="wd-20p border-bottom-0">{{ trans('translation.Processes') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>

                                                <td>{{ $section_data->description }}</td>
                                                <td>
                                                    @foreach ($section_data->patients as $patient_name)
                                                        <ul>
                                                            {{ $patient_name->name }}
                                                        </ul>
                                                    @endforeach
                                                </td>
                                                <td>
                                                    @foreach ($section_data->doctors as $doctor_name)
                                                        <ul>
                                                            {{ $doctor_name->name }}
                                                        </ul>
                                                    @endforeach
                                                </td>
                                                <td>
                                                    <a class="modal-effect btn btn-sm btn-info" data-effect="effect-scale"
                                                        data-toggle="modal" href="#edit}">{{
        __('translation.edit') }}<i class="las la-pen"></i></a>
                                                    <a class="modal-effect btn btn-sm btn-danger" data-effect="effect-scale"
                                                        data-toggle="modal" href="#delete">{{
        __('translation.delete') }}<i class="las la-trash"></i></a>
                                                </td>
                                            </tr>

                                            {{-- @include('dashboard.sections.edit') --}}
                                            {{-- @include('dashboard.sections.delete') --}}

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            {{-- {{$section_id}} --}}
                            <Showsection :data="{{ json_encode($section_id) }}" />

                        </div>
                    </div>

                    @include('dashboard.sections.add')
                    @include('dashboard.doctors.add')


                </div>

            </div>
        </div>
    </div>
@endsection
