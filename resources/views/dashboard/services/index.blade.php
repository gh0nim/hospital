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
                                    {{-- <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#add">
                                       {{__('translation.add_section')}}
                                    </button> --}}
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table text-md-nowrap" id="example2">
                                        <thead>
                                            <tr>

                                                <th class="wd-15p border-bottom-0">#</th>
                                                <th class="wd-15p border-bottom-0">
                                                    {{ trans('translation.section_name') }}</th>
                                                <th class="wd-15p border-bottom-0">
                                                    {{ trans('translation.section_description') }}
                                                </th>
                                                <th class="wd-20p border-bottom-0">{{ trans('translation.created_at') }}
                                                </th>
                                                <th class="wd-20p border-bottom-0">{{ trans('translation.services') }}</th>
                                                <th class="wd-20p border-bottom-0">{{ trans('translation.doctors') }}</th>
                                                <th class="wd-20p border-bottom-0">{{ trans('translation.Processes') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            {{-- @foreach ($services as $section)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td><a
                                                            href="{{ route('services.edit', $section->id) }}">{{ $section?->name }}</a>
                                                    </td>
                                                    <td>{{ \Str::limit($section->description, 50) }}</td>
                                                    <td>{{ $section->created_at->diffForHumans() }}</td>
                                                    <td>{{ $section->patients->count()  }}</td>
                                                    <td>{{ $section->doctors->count() }}</td>
                                                    <td>
                                                        <a class="modal-effect btn btn-sm btn-info"
                                                            data-effect="effect-scale" data-toggle="modal"
                                                            href="#edit{{ $section->id }}">{{ __('translation.edit') }}<i
                                                                class="las la-pen"></i></a>
                                                        <a class="modal-effect btn btn-sm btn-danger"
                                                            data-effect="effect-scale" data-toggle="modal"
                                                            href="#delete{{ $section->id }}">{{ __('translation.delete') }}<i
                                                                class="las la-trash"></i></a>
                                                    </td>


                                                </tr>

                                                @include('dashboard.services.edit')
                                                @include('dashboard.services.delete')
                                            @endforeach --}}
                                        </tbody>
                                    </table>
                                </div>
                            </div><!-- bd -->
                        </div><!-- bd -->
                    </div>

                    @include('dashboard.services.add')
                    @include('dashboard.doctors.add')


                </div>

            </div>
        </div>
    </div>

@endsection
