@if(isset($trustReturnData))
<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('due') ? 'has-error' : '' }}">
        <label for="total returns" class="control-label col-md-6">Total Returns</label>
        <div class="col-md-12">
           <input type="hidden" name="id" value="{{ $trustIncorporationID }}">
            <input class="form-control" name="due" type="number" id="due" value="{{ $trustReturnData->due }}" required>
            {!! $errors->first('due', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('last_payment_date') ? 'has-error' : '' }}">
        <label for="lastPaymentDate" class="control-label col-md-6">Last Payment Date</label>
        <div class="col-md-12">
            <input class="form-control" name="last_payment_date" type="date" id="last_payment_date"  value="{{ $trustReturnData->last_payment_date }}" required>
            {!! $errors->first('last_payment_date', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>


<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('description') ? 'has-error' : '' }}">
        <label for="lastPaymentDate" class="control-label col-md-6">Description</label>
        <div class="col-md-12">
            <input class="form-control" name="description" type="text" id="description" value="{{ $trustReturnData->description }}" required>
            {!! $errors->first('description', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>

@else

<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('due') ? 'has-error' : '' }}">
        <label for="total returns" class="control-label col-md-6">Total Returns</label>
        <div class="col-md-12">
           <input type="hidden" name="id" value="{{ $trustIncorporationID }}">
            <input class="form-control" name="due" type="number" id="due" required>
            {!! $errors->first('due', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('last_payment_date') ? 'has-error' : '' }}">
        <label for="lastPaymentDate" class="control-label col-md-6">Last Payment Date</label>
        <div class="col-md-12">
            <input class="form-control" name="last_payment_date" type="date" id="last_payment_date" required>
            {!! $errors->first('last_payment_date', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>


<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('description') ? 'has-error' : '' }}">
        <label for="lastPaymentDate" class="control-label col-md-6">Description</label>
        <div class="col-md-12">
            <input class="form-control" name="description" type="text" id="description" required>
            {!! $errors->first('description', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>



@endif
