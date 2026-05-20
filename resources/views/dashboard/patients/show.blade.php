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
                                        {{ $patient_data->name}}
                                    </div>
                                    <table class="table text-md-nowrap" id="example2">
                                        <thead>
                                            <tr>
                                                <th class="wd-15p border-bottom-0">
                                                    {{ trans('translation.patient_description') }}
                                                </th>
                                                <th class="wd-20p border-bottom-0">{{ trans('translation.sections') }}</th>
                                                <th class="wd-20p border-bottom-0">{{ trans('translation.gender') }}</th>
                                                <th class="wd-20p border-bottom-0">{{ trans('translation.date_of_birth') }}
                                                </th>
                                                <th class="wd-20p border-bottom-0">{{ trans('translation.doctors') }}</th>
                                                <th class="wd-20p border-bottom-0">{{ trans('translation.Processes') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>

                                                <td>{{ $patient_data->discription }}</td>
                                                <td>{{ $patient_data->section->name }}</td>
                                                <td> {{ $patient_data->Gender == 1? "Male" : 'Female'}}</td>
                                                <td>{{ $patient_data->Date_of_Birth }}</td>


                                                <td>
                                                <?php use App\Models\Doctor ;
                                                $doctor_name = Doctor::findOrFail($patient_data->doctor_id);
                                                ?>

                                                    {{ $doctor_name->name }}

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
                            <Showsection :data="{{ json_encode($patient_data->id) }}" />

                        </div>
                    </div>

                    @include('dashboard.sections.add')
                    @include('dashboard.doctors.add')


                </div>

            </div>
        </div>
    </div>
@endsection
