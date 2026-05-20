@extends('layouts.dash')
@section('dashcontent')
    <div class="container-scroller">

        @include('dashboard.temp.sidebar')
        @include('dashboard.temp.mainbar')
        <div class="container-fluid page-body-wrapper">
            <div class="main-panel">
                {{-- <a href="{{ route('index') }}">my_website</a> --}}
                <div class="row row-sm">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-header pb-0">
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#add">
                                      {{-- {{trans('translation/ar/Doctors.add_doctor')}} --}}
                                      {{ __("translation.add_doctor") }}
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table text-md-nowrap" id="example2">
                                        <thead>
                                        <tr>

                                            <th class="wd-15p border-bottom-0">#</th>
                                            <th class="wd-15p border-bottom-0">{{trans("translation.section_name")}}</th>
                                            <th class="wd-15p border-bottom-0">{{trans("translation.description")}}</th>
                                            <th class="wd-20p border-bottom-0">{{trans("translation.created_at")}}</th>
                                            <th class="wd-20p border-bottom-0">{{trans("translation.Processes")}}</th>
                                        </tr>
                                        </thead>
                                        <tbody>

                                       @foreach($doctors as $doctor)
                                           <tr>
                                               <td>{{$loop->iteration}}</td>
                                               <td>{{$doctor->name}}</td>
                                               <td>{{$doctor->email}}</td>
                                               <td>{{$doctor->phone}}</td>
                                               <td>{{$doctor->section->name}}</td>

                                           </tr>

                                           {{-- @include('dashboard.sections.edit') --}}
                                           {{-- @include('dashboard.sections.delete') --}}

                                       @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div><!-- bd -->
                        </div><!-- bd -->
                    </div>
                    <!--/div-->

                {{-- @include('dashboard.sections.add') --}}
                <!-- /row -->

            </div>
                <!-- content-wrapper ends -->
                <!-- partial:../../partials/_footer.html -->

                <!-- partial -->
            </div>
            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->




@endsection
