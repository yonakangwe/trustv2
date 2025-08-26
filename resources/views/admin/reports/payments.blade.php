<?php
$uniqueID = sha1(time() . uniqid());
?>
<div class="row">
    <div class="col-md-12">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <!-- <h5 class="m-0 text-dark">Download Report</b></h5> -->
                        <br>
                    </div><!-- /.col -->
                    <div class="col-sm-2">
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->
        <!-- Chart's container -->

        <div class="row">
            <div class="col-md-12">
                <form action="{{ route('admin.report.trust_payment_report') }}" method="post">
                    {{ csrf_field() }}
                    <div class="form-group">
                      <label for="" class="col-md-4 control-label"> Start Date </label>
                      <div class="col-md-4">
                        <input type="date" name="start_date" class="form-control" required>
                      </div>
                    </div>

                    <div class="form-group">
                      <label for="" class="col-md-4 control-label"> End Date </label>
                      <div class="col-md-4">
                        <input type="date" name="end_date" class="form-control">
                      </div>
                    </div>

                    <div class="form-group ">
                      <label for="region_id" class="col-md-4 control-label">Select Status</label>
                      <div class="col-md-4">
                        <select class="form-control select2bs4" id="payment_status_id" name="payment_status_id">
                          <option value="">Choose Payment Status</option>
                          @foreach (['1' => "PAID",'0'=>'UNPAID'] as $key => $status)
                          <option value="{{ $key }}">
                            {{ $status }}
                          </option>
                          @endforeach
                        </select>
                      </div>
                    </div>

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


                    <!-- <div class="form-group">
                        <label for="" class="col-md-4 control-label"> Start Date </label>
                        <div class="col-md-4">
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="" class="col-md-4 control-label"> End Date </label>
                        <div class="col-md-4">
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                    </div> -->


                    <div class="form-group">
                        <div class="col-md-4">
                            <input class="btn btn-primary" type="submit" value="Generate Report">
                        </div>
                    </div>
                </form>
            </div>


        </div>
    </div>
</div>
</div>
