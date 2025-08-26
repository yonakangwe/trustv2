<div class="form-group {{ $errors->has('name') ? 'has-error' : '' }}">
    <label for="name" class="col-md-8 control-label">{{ $swQuestion }}( {{ $enQuestion }})</label>
    <div class="col-md-4">
        <input class="form-control" name="answer" type="text" id="answer" value="" minlength="1" maxlength="45" required="true" >
        <input class="form-control" type="hidden"  name="rid" id="rid" value="{{ $rid }}" required="true" >
        <input class="form-control" type="hidden"  name="sid" id="sid" value="{{ $sid }}" required="true" >
        <input class="form-control" type="hidden"  name="rqCode" id="rqCode" value="{{ $rqCode }}" required="true" >
        <input class="form-control" type="hidden"  name="nida" id="nida" value="{{ $nida }}" required="true">
    </div>
</div>

<div class="col-md-4">
  <div class="form-group">
    <button class="btn btn-primary" id="verifyNinBtn" onclick="SubmitQuestion()">Submit Answer</button>
  </div>
</div>
