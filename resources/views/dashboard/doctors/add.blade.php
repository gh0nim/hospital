<!-- Modal -->
<div class="modal fade" id="add_doctor" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{ trans('translation.add_doctor') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('doctors.create') }}" method="post" autocomplete="off"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <label for="exampleInputPassword1">{{ trans('translation.doctor') }}</label>

                    <input type="text" name="doctor_name" class="form-control">
                    <label>{{ trans('translation.doctor_section') }}</label>
                    <select name="doctor_section" class="form-control SlectBox" onclick="console.log($(this).val())"
                        onchange="console.log('change is firing')">
                        <!--placeholder-->
                        @foreach ($sections as $section)
                            <option value="{{ $section->id }}"> {{ $section->name }}</option>
                        @endforeach
                    </select>

                    <label>{{ trans('translation.doctor_phone') }}</label>
                    <input type="text" name="doctor_phone" class="form-control">

                    <label>{{ trans('translation.doctor_status') }}</label>
                    <select class="form-control SlectBox" name="doctor_status" id="doctor_status">
                        <option value="1">{{ trans('translation.active') }}</option>
                        <option value="0">{{ trans('translation.not_active') }}</option>
                    </select>



                    <label>{{ trans('translation.appointments') }}</label>

                    <select class="form-control SlectBox" name="appointments[]" id="appointments" multiple >
                        @foreach ($days as $day)
                            <option  name="appointments[]" value="{{$day}}">{{ $day }}</option>
                        @endforeach

                    </select>


                    <label>{{ trans('translation.doctor_email') }}</label>
                    <input type="email" name="doctor_email" class="form-control">

                    <label>{{ trans('translation.password') }}</label>
                    <input type="password" name="doctor_password" class="form-control">

                    <label for="exampleInputEmail1">
                        {{ trans('translation.doctor_photo') }}</label>
                    <div class="col-md-11 mg-t-5 mg-md-t-0">
                        <input type="file" accept="image/*" name="photo" onchange="loadFile(event)">
                        <img style="border-radius:50%" width="150px" height="150px" id="output" />
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                   data-dismiss="modal">{{ trans('translation.close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ trans('translation.submit') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    var loadFile = function(event) {
        var output = document.getElementById('output');
        output.src = URL.createObjectURL(event.target.files[0]);

        output.onload = function() {
            URL.revokeObjectURL(output.src) // free memory

        }
        console.log(event.target.files[0]);
    };


</script>
