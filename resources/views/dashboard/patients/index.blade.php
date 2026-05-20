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
                            <div class="card-header pb-0">
                                <div class="d-flex justify-content-between">
                                    {{-- <button type="button" class="btn btn-primary" data-toggle="modal"
                                        data-target="#add">
                                        {{ __("translation.add_patient") }}
                                    </button> --}}
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table text-md-nowrap" id="example2">
                                        <thead>
                                            <tr>

                                                <th class="wd-15p border-bottom-0">#</th>
                                                <th class="wd-15p border-bottom-0">{{ trans('translation.patient_name') }}
                                                </th>
                                                </th>
                                                <th class="wd-15p border-bottom-0">{{ trans('translation.phone') }}
                                                </th>
                                                <th class="wd-15p border-bottom-0">
                                                    {{ trans('translation.patient_section') }}
                                                </th>
                                                <th class="wd-15p border-bottom-0">{{ trans('translation.patient_status') }}
                                                </th>
                                                <th class="wd-15p border-bottom-0">{{ trans('translation.Processes') }}</th>

                                            </tr>
                                        </thead>
                                        <tbody>


                                            @foreach ($patients as $patient)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>
                                                        <a href="{{ route('patients.show', $patient->id) }}">
                                                            {{ $patient->name }}</a>
                                                    </td>
                                                    <td>{{ $patient->phone }}</td>
                                                    <td>{{ $patient->section->name }}</td>
                                                    <td>{{ $patient->status == 0 ? __('translation.not_active') : __('translation.active') }}
                                                    </td>
                                                    <td>
                                                        <a class="modal-effect btn btn-sm btn-inverse-warning"
                                                            data-effect="effect-scale" data-toggle="modal"
                                                            href="#edit{{ $patient->id }}">{{ __('translation.edit') }}<i
                                                                class="las la-pen"></i></a>
                                                        <a class="modal-effect btn btn-sm btn-inverse-danger"
                                                            data-effect="effect-scale" data-toggle="modal"
                                                            href="#delete{{ $patient->id }}">{{ __('translation.delete') }}<i
                                                                class="las la-trash"></i></a>
                                                    </td>

                                                </tr>

                                                @include('dashboard.patients.edit')
                                                @include('dashboard.patients.delete')
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>


                            {{-- vue component --}}
                            {{--
                            <Patients /> --}}
                        </div>
                    </div>


                    @include('dashboard.patients.add')
                    @include('dashboard.sections.add')

                </div>

            </div>
        </div>
    </div>
@endsection
