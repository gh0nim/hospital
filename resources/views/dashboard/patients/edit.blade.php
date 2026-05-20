<!-- Modal -->
<div class="modal fade" id="edit{{ $patient->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{ trans('translation.edit_patient') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('patients.edit') }}" method="post">
                @csrf
                <div class="modal-body">
                    <label for="exampleInputPassword1">{{ trans('translation.patient_name') }}</label>
                    <input type="hidden" name="id" value="{{ $patient->id }}">
                    <input type="text" name="patient_name" value="{{ $patient->name }}" class="form-control">

                    <label>{{ trans('translation.patient_section') }}</label>


                    <select name="patient_section" class="form-control SlectBox">
                        <!--placeholder-->

                        @foreach ($sections as $section)
                            <option selected value="{{ $section->id }}"> {{ $section->name }}</option>
                        @endforeach
                    </select>

                    <label>{{ trans('translation.patient_phone') }}</label>
                    <input type="text" name="patient_phone" value="{{ $patient->phone }}" class="form-control">

                    <label>{{ trans('translation.patient_status') }}</label>
                    <select name="patient_status" class="form-control">
                            <option value="1"> {{ trans('translation.active') }}</option>
                            <option value="0"> {{ trans('translation.not_active') }}</option>
                    </select>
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
