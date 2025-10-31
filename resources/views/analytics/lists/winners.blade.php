<div class="py-6">
    <div class="mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
            @include('analytics.partials.pre-table', ['fields' => $fields])

            <div class="table-overflow-container" style="overflow: scroll;">
                <table class="table mt-6">
                    <thead>
                    <tr>
                        @foreach($fields as $field)
                            @if($field->type !== 'id' && $field->type !== 'foreign')
                                <th class="column-wrapper" name="{{$field->id}}">
                                    {{ $field->title }}
                                    <div class="button-wrapper">
                                        <button value="" name="{{$field->id}}" class="sort-btn"></button>
                                    </div>
                                </th>
                            @endif
                        @endforeach
                    </tr>
                    </thead>
                    <tbody>
                    @include('analytics.partials.table-body-clients', ['fields'=>$fields, 'rows'=> $rows, 'page_id' => $page_id])
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
