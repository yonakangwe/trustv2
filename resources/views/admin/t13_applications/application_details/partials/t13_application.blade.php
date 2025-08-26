<div class="card">
    <div class="card-body">
        <dl class="dl-horizontal">
            <dt>{{ trans('t13_applications.application_id') }} Request ID</dt>
            <dd>{{ $t13Application->application_id }}</dd>

            <dt>New Proposed Title</dt>
            <dd>{{ optional($t13Application->t12Application)->proposed_title }}</dd>

            <dt>Minute of the meeting approving the change</dt>
            <dd><a href="{{ asset(optional($t13Application->t12Application)->minute_attachment) }}">Download Minute</a> </dd>
            <dt>Form TI.2</dt>
            <dd><a href="{{ asset(optional($t13Application->t12Application)->formt12_attachment) }}">Download Form T1.2</a> </dd>

            <dt>Form TI.3</dt>
            <dd><a href="{{ asset($t13Application->formt13_attachment) }}">Download Form T1.3</a> </dd>

        </dl>
    </div>
</div>
