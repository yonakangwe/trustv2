<div class="card">
    <div class="card-body">
        <dl class="dl-horizontal">
            <dt>{{ trans('t15_applications.application_id') }}</dt>
            <dd>{{ $t15Application->application_id }}</dd>

            <dt>{{ trans('t15_applications.t12_application_id') }}</dt>
            <dd>{{ optional($t15Application->t12Application)->proposed_title }}</dd>

            <dt>{{ trans('t12_applications.minute_attachment') }}</dt>
            <dd><a href="{{ asset(optional($t15Application->t12Application)->minute_attachment) }}">Download Minute</a> </dd>
            <dt>{{ trans('t12_applications.formt12_attachment') }}</dt>
            <dd><a href="{{ asset(optional($t15Application->t12Application)->formt12_attachment) }}">Download Form T1.2</a> </dd>

            <dt>{{ trans('t15_applications.formt15_attachment') }}</dt>
            <dd><a href="{{ asset($t15Application->formt15_attachment) }}">Download Form T1.3</a> </dd>

        </dl>
    </div>
</div>
