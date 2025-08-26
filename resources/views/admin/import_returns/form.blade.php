
<div class="form-group {{ $errors->has('excel_file') ? 'has-error' : '' }}">
    <label for="excel_file" class="col-md-2 control-label">Trust Returns</label>
    <div class="col-md-10">
        <input class="form-control" name="excel_file" type="file" id="excel_file"  required="true" placeholder="trust returns">
    </div>
</div>
