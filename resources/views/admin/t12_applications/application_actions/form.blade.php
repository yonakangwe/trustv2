<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('role_id') ? 'has-error' : '' }}">
        <label for="role_id" class="control-label col-md-6">Send To:</label>
        <div class="col-md-12">
          <select class="form-control select2bs4" id="role_id" name="role_id" required>
            	@foreach ($roles as $key => $role)
    			    <option value="{{ $key }}">
    			    	{{ $role }}
    			    </option>
    		    	@endforeach
            </select>

        </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('comments') ? 'has-error' : '' }}">
        <label for="comments" class="control-label col-md-6">Comments</label>
        <div class="col-md-12">
          <input type="hidden" name="id" value="{{$trustApplicationProgressID}}">
          <textarea class="form-control" cols="50" rows="10" name="comments" id="comments"  required="true" placeholder=""></textarea>
          {!! $errors->first('comments', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>
