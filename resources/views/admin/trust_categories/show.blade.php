<div class="card">
    <div class="card-body">
        <dl class="dl-horizontal">
            <dt>{{ trans('trust_categories.name') }}</dt>
            <dd>{{ $trustCategory->name }}</dd>
            <dt>{{ trans('trust_categories.description') }}</dt>
            <dd>{{ $trustCategory->description }}</dd>
            <dt>{{ trans('trust_categories.created_at') }}</dt>
            <dd>{{ $trustCategory->created_at }}</dd>
            <dt>{{ trans('trust_categories.updated_at') }}</dt>
            <dd>{{ $trustCategory->updated_at }}</dd>

        </dl>
    </div>
</div>
