<div class="py-6">
    <div class="mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
            <!--
{{--            @if(!isset($client))--}}
            {{--                <div class="mt-2">--}}
            {{--                    <div id="type-radio" class="flex items-center justify-center">--}}
            {{--                        <div class="flex items-center mr-5">--}}
            {{--                            <input type="radio" id="type-opened" name="radio" checked--}}
            {{--                                   class="w-4 h-4 text-blue-600 bg-gray-100 focus:ring-blue-500 dark:focus:ring-blue-600--}}
            {{--                                           border-gray-300 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">--}}
            {{--                            <label class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Открытые</label>--}}
            {{--                        </div>--}}
            {{--                        <div class="flex items-center">--}}
            {{--                            <input type="radio" id="type-closed" name="radio"--}}
            {{--                                   class="w-4 h-4 text-blue-600 bg-gray-100 focus:ring-blue-500 dark:focus:ring-blue-600--}}
            {{--                                           border-gray-300 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">--}}
            {{--                            <label class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Закрытые</label>--}}
            {{--                        </div>--}}
            {{--                    </div>--}}
            {{--                </div>--}}
            {{--            @endif--}}-->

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
                    @include('analytics.partials.table-body', ['fields'=>$fields, 'rows'=> $rows, 'page_id' => $page_id])
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
