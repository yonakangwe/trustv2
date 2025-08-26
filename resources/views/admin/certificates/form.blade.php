<div class="col-md-4">
    <div class="form-group">
        <label for="certificate_type{{$uniqueID}}" class="control-label">Certificate Type<span style="color:red;">***</span></label>
            <select class="form-control select2bs4" name="certificate_type_id" id="certificate_type{{$uniqueID}}">
            @foreach ($certificate_types as $key => $certificate)
            <option value="{{ $key }}">
              {{ $certificate }}
            </option>
            @endforeach
          </select>
    </div>
  </div>
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('certificate_number') ? 'has-error' : '' }}">
        <label for="application_id" class="control-label">Application Request ID</label>
        <div class="">
            <input class="form-control" name="application_id"  type="text" id="application_id" required="true">
            {!! $errors->first('application_id', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
