<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('formt15_attachment') ? 'has-error' : '' }}">
        <h5  class="my-1 float-left">&nbsp;Trust Incorporation :THE REGISTERED TRUSTEES OF  {{ ($trustIncorporation->trustProposedTitle)->title }}</h5>
        <div class="col-md-6">
            <input type="hidden" name="trust_incorporation_id" value="{{ $trustIncorporation->id}}">
        </div>
    </div>
  </div>
</div>
