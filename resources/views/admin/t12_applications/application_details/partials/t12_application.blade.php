<div class="card">
    <div class="card-body">
        <dl class="dl-horizontal">
          <dt>{{ trans('t12_applications.application_id') }}</dt>
          <dd>{{ $t12Application->application_id }}</dd>

          <dt>{{ trans('t12_applications.proposed_title') }}</dt>
          <dd>{{ $t12Application->proposed_title }}</dd>


          <dt>{{ trans('t12_applications.formt12_attachment') }}</dt>
          <dd><a href="{{ asset($t12Application->formt12_attachment) }}">Download Form T1.2</a></dd>
          <dt>{{ trans('t12_applications.minute_attachment') }}</dt>
          <dd> <a href="{{ asset($t12Application->minute_attachment) }}">Download Minute </a></dd>




        </dl>
    </div>
</div>
