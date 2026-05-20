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
                                    <button id="btn_delete_all" type="button" class="btn btn-danger" data-toggle="modal"
                                        data-target="#delete_all">
                                        {{ __('translation.delete_all') }}
                                    </button>
                                </div>
                            </div>


                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table text-md-nowrap" id="example2">
                                        <thead>
                                            <tr>
                                                <th class="wd-15p border-bottom-0">#</th>
                                                <th class="wd-15p border-bottom-0">
                                                <input name="check_all" id="example-select-all" type="checkbox" />
                                                </th>
                                                <th class="wd-15p border-bottom-0">{{ trans('translation.doctor_name') }}
                                                </th>
                                                </th>
                                                <th class="wd-15p border-bottom-0">{{ trans('translation.doctor_phone') }}
                                                </th>
                                                <th class="wd-15p border-bottom-0">{{ trans('translation.doctor_section') }}
                                                </th>
                                                <th class="wd-15p border-bottom-0">{{ trans('translation.doctor_status') }}
                                                </th>
                                                <th class="wd-15p border-bottom-0">{{ trans('translation.appointments') }}
                                                </th>
                                                <th class="wd-15p border-bottom-0">{{ trans('translation.doctor_photo') }}
                                                </th>
                                                <th class="wd-15p border-bottom-0">{{ trans('translation.Processes') }}</th>

                                            </tr>
                                        </thead>
                                        <tbody>


                                            @foreach ($doctors as $doctor)
                                                                                <tr>
                                                                                    <td>{{ $loop->iteration }}</td>
                                                                                    <td>
                                                                                        <input type="checkbox" id="delete_select_id" name="delete_select"
                                                                                            value="{{ $doctor->id }}" class="delete_select">
                                                                                    </td>
                                                                                    <td>{{ $doctor->name }}</td>
                                                                                    <td>{{ $doctor->phone }}</td>
                                                                                    <td>{{ $doctor->section->name }}</td>
                                                                                    <td>{{ $doctor->status == 0 ? __('translation.not_active') :
                                                __('translation.active') }}
                                                                                    </td>
                                                                                    <td>
                                                                                        {{ $doctor->appointments[0]->name ?? 'No Appointments' }}
                                                                                    </td>


                                                                                    <td>
                                                                                        @isset($doctor->image->file_name)
                                                                                            <img src="{{ asset('images/Doctors_images/' . $doctor->image->file_name) }}"
                                                                                                style="border-radius:50%" width="50px" height="50px">
                                                                                        @else
                                                                                            <img src="{{ asset('images/Doctors_images/pic-1.png') }}"
                                                                                                style="border-radius:50%" width="50px" height="50px">
                                                                                        @endisset
                                                                                    </td>

                                                                                    <td>
                                                                                        <a class="mr-2 modal-effect btn btn-sm btn-info" id="boobs"
                                                                                            data-effect="effect-scale" data-toggle="modal"
                                                                                            onclick="onClickFunc(event)" href="#edit{{ $doctor->id }}">{{
                                                __('translation.edit') }}<i class="las la-pen"></i></a>
                                                                                        <a class="modal-effect btn btn-sm btn-danger" data-effect="effect-scale"
                                                                                            data-toggle="modal" href="#delete{{ $doctor->id }}">{{
                                                __('translation.delete') }}<i class="las la-trash"></i></a>

                                                                                    </td>

                                                                                </tr>
                                                                                @include('dashboard.doctors.edit')
                                                                                @include('dashboard.doctors.delete')
                                                                                @include('dashboard.doctors.delete_all')
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            {{-- --------------- vue components ---------- --}}






                        </div>

                        @include('dashboard.doctors.delete_all')
                        @include('dashboard.doctors.add')
                        @include('dashboard.sections.add')



                    </div>

                </div>
            </div>
        </div>
@endsection
    {{-- to show selected picture --}}
    <script>
        var onClickFunc = function (event) {
            var edit_output = document.getElementById('edit_output');
            var image_file_name = document.getElementById('image_file_name');
            var image_file_name_value = image_file_name['value'];
            console.log(edit_output['src']);
        }
    </script>
