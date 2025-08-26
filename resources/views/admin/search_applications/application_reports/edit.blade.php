<form action="{{ route('admin.search_application_action.generate_search_report') }}" method="post">
                  @csrf
    @include('admin.search_applications.application_reports.form',[
                               'searchApplication' => $searchApplication,
                               'trustApplicationProgressID' => $trustApplicationProgressID
                        ])
     <button type="submit" class="btn btn-block btn-primary">Generate Report<i class="fa fa-angle-double-right"></i> </button>

</form>
