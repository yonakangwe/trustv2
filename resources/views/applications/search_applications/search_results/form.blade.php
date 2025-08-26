
  <div class="col-md-4">
    <div class="form-group {{ $errors->has('certificate_number') ? 'has-error' : '' }}">
        <label for="application_id" class="control-label">Control Number</label>
        <div class="">
            <input class="form-control" name="application_id"  type="text" id="application_id" required="true">
            {!! $errors->first('application_id', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>


    <div class="col-md-4">
      <div class="form-group {{ $errors->has('mobile_number') ? 'has-error' : '' }}">
          <label for="mobile_number_id" class="control-label">Mobile Number</label>
          <div class="">
              <input class="form-control" name="mobile_number_id"  type="text" id="mobile_number_id" required="true">
              {!! $errors->first('mobile_number_id', '<p class="help-block">:message</p>') !!}
          </div>
      </div>
    </div>
