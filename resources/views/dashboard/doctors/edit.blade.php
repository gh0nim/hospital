<!-- Modal -->
<div class="modal fade" id="edit{{ $doctor->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{ trans('translation.edit_doctor') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('doctors.edit') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <label for="exampleInputPassword1">{{ trans('translation.doctor_name') }}</label>
                    <input type="hidden" name="id" value="{{ $doctor->id }}">
                    <input type="text" name="doctor_name" value="{{ $doctor->name }}" class="form-control">

                    <label>{{ trans('translation.doctor_section') }}</label>


                    <select name="doctor_section" class="form-control SlectBox">
                        <!--placeholder-->

                        @foreach ($sections as $section)
                            <option value="{{ $section->id }}"
                                {{ old('doctor_section') == $section->name ? 'selected' : '' }}>
                                {{ $section->name }}
                                {{-- value="{{ $section->id }}"> {{ $section->name }} --}}
                            </option>
                        @endforeach
                    </select>

                    <label>{{ trans('translation.doctor_phone') }}</label>
                    <input type="text" name="doctor_phone" value="{{ $doctor->phone }}" class="form-control">

                    <label>{{ trans('translation.doctor_status') }}</label>
                    <select name="doctor_status" class="form-control">
                        <option value="{{ 1 }}"> {{ trans('translation.active') }}</option>
                        <option value="{{ 0 }}"> {{ trans('translation.not_active') }}</option>
                    </select>
                    <label>{{ trans('translation.appointments') }}</label>

                    <select class="form-control SlectBox" name="appointments[]" id="appointments" multiple>
                        @foreach ($days as $day)
                            <option name="appointments[]" value="{{ $day }}">{{ $day }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-11 mg-t-5 mg-md-t-0">

                    <label for="exampleInputEmail1">
                        {{ trans('translation.doctor_photo') }}</label>



                    <input type="file" accept="image/*" name="photo" id="prev_output"
                        onchange="edit_loadFile1(event)">

                    @isset($doctor->image->file_name)
                        <img src="{{ asset('images/Doctors_images/' . $doctor->image->file_name) }}"
                            style="border-radius:50%" width="50px" height="50px">
                    @else
                        <img src="{{ asset('images/Doctors_images/pic-1.png') }}" style="border-radius:50%" width="50px"
                            height="50px">
                    @endisset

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
    var edit_loadFile1 = function(event) {

        var edit_output = document.getElementById('edit_output');
        console.log(edit_output); //input

        edit_output.src = URL.createObjectURL(event.target.files[0]);
        console.log(event.target.files[0]); //image

        edit_output.onload = function() {
            URL.revokeObjectURL(edit_output.src) // free memory
        }
        var prev_output = document.getElementById('prev_output');
        console.log(prev_output)

    };
</script>
