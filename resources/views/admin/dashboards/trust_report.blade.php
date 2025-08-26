<br>
  <div class="row">
     <div class="col-md-12">
        <div class="card">

           <div class="card-body">
              <div id="accordion">
                 <div class="card card-default">
                    <div class="card-header">
                       <h4 class="card-title w-100">
                          <a class="d-block w-100" data-toggle="collapse" href="#collapseOne">
                          List All Trust
                          </a>
                       </h4>
                    </div>
                    <div id="collapseOne" class="collapse" data-parent="#accordion">
                       <div class="card-body">

                         <form action="{{ route('admin.trust_report_dashboard.get_all_trust') }}" method="post" class="form">
                            @csrf
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="Name" class="float-left">Choose Region
                                        <span style="color:red">*</span>
                                    </label>
                                    <select class="form-control select2" name="region_id" required>
                                        <option value="0">--All--</option>
                                        @foreach($regions as $key => $value)
                                        <option value="{{ $key }}">{{ $value}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="Name" class="float-left">Choose Trust Category
                                        <span style="color:red">*</span>
                                    </label>
                                    <select class="form-control select2" name="trust_category_id" required>
                                        <option value="0">--All--</option>
                                        @foreach($trustCategories as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="Name" class="float-left">Approval Status
                                        <span style="color:red">*</span>
                                    </label>
                                    <select class="form-control select2" name="approval_status_id" required>
                                        @foreach($approvalStatuses as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-info btn-md float-left">Generate Report</button>
                            </div>
                        </form>

                       </div>
                    </div>
                 </div>





                 <div class="card card-default">
                    <div class="card-header">
                       <h4 class="card-title w-100">
                          <a class="d-block w-100" data-toggle="collapse" href="#collapseTwo">
                          List All Trust Per District
                          </a>
                       </h4>
                    </div>
                    <div id="collapseTwo" class="collapse" data-parent="#accordion">
                       <div class="card-body">
                         <form action="/rims/research-permit-report/application-status" method="post" class="form">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="Name" class="float-left">Choose Region
                                        <span style="color:red">*</span>
                                    </label>
                                    <select class="form-control select2" name="region_id" required>
                                        <option value="0">--All--</option>
                                        @foreach($regions as $key => $value)
                                        <option value="{{ $key }}">{{ $value}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="Name" class="float-left">Choose District
                                        <span style="color:red">*</span>
                                    </label>
                                    <select class="form-control select2" name="district_id" required>
                                        <option value="0">--All--</option>
                                        @foreach($regions as $key => $value)
                                        <option value="{{ $key }}">{{ $value}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="Name" class="float-left">Choose Trust Category
                                        <span style="color:red">*</span>
                                    </label>
                                    <select class="form-control select2" name="trust_category_id" required>
                                        <option value="0">--All--</option>
                                        @foreach($trustCategories as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="Name" class="float-left">Approval Status
                                        <span style="color:red">*</span>
                                    </label>
                                    <select class="form-control select2" name="approval_status_id" required>
                                        @foreach($approvalStatuses as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                       </div>
                    </div>
                 </div>



              </div>
           </div>
     </div>
  </div>
