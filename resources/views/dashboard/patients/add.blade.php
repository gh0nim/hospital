<!-- Modal -->
<div class="modal fade" id="add_patient" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{ trans('translation.add_patient') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('patients.create') }}" method="post" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <label for="exampleInputPassword1">{{ trans('translation.patient_name') }}</label>
                    <input type="text" name="patient_name" class="form-control">

                    <label>{{ trans('translation.patient_section') }}</label>


                    {{-- --------- ajax selection ------- --}}
                    <select name="patient_section" class="form-control SlectBox">
                        <!--placeholder-->
                        @foreach ($sections as $section)
                            <option value="{{ $section->id }}"> {{ $section->name }}</option>
                        @endforeach
                    </select>

                    <label>{{ trans('translation.doctor_responsable') }}</label>
                    <select class="form-control SlectBox" name="doctor_responsable" id="doctor_responsable">
                        @foreach ($doctors as $doctor)
                            <option value="{{$doctor->id}}">{{$doctor->name}}</option>
                        @endforeach
                    </select>


                    <label>{{ trans('translation.phone') }}</label>
                    <input type="text" name="patient_phone" class="form-control">

                    <label>{{ trans('translation.patient_discription') }}</label>
                    <input type="text" name="patient_discription" class="form-control">

                    <label>{{ trans('translation.gender') }}</label>
                    <select class="form-control SlectBox" name="patient_gender" id="patient_gender">
                        <option value="1">{{ trans('translation.male') }}</option>
                        <option value="0">{{ trans('translation.female') }}</option>
                    </select>

                    <label>{{ trans('translation.date_of_birth') }}</label>
                    <input type="date" name="date_of_birth" class="form-control">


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



<!-- In your Blade view -->




<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        $('select[name="patient_section"]').on('change', function () {
            var sectionId = $(this).val();
            console.log(sectionId);

            if (sectionId) {

                $.ajax({
                    url: "{{ url('ajaxFunc') }}/" + sectionId,
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('select[name="doctor_responsable"]').empty();
                        $.each(data, function (key, value) {
                            $('select[name="doctor_responsable"]').append('<option value="' +
                                key + '">' + value + '</option>');
                        });
                    }
                });
            } else {
                $('#doctor_responsable').empty();
                $('#doctor_responsable').append('<option value="">Select Doctor</option>');
            }
        })
    });
</script>
