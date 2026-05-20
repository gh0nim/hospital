<!-- Modal -->
<div class="modal fade" id="delete{{ $patient->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{trans('translation.delete_patient')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('patients.delete') }}" method="post">
               {{ csrf_field() }}
            <div class="modal-body">
                <input type="hidden" name="id"
                value="{{ $patient->id }}">
                <h5>{{trans('translation.warning')}} </h5>
                <h5>Delete {{$patient->name}}</h5>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    {{trans('translation.close')}}
                </button>
                <button type="submit" class="btn btn-danger">
                    {{trans('translation.submit')}}
                </button>
            </div>
            </form>
        </div>
    </div>
</div>
