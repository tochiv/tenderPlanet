@php
    $curID = \App\Models\AnalyticsFields::where('page_id', $page_id)->where('alias', 'currency_id')->first()->id;
    $currencies = \App\Models\Currency::all();
@endphp

@foreach($rows as $key => $row)
    @php
        $id = $row[min($fields->toArray())['id']];
        $number = \App\Models\Tender::where('id', '=', $id)->pluck('number')[0];
        $currency = $row[$curID];
    @endphp

    <tr name="{{$key}}">
        @foreach($fields as $field)
            @if($field->type !== 'id' && $field->type !== 'foreign')
                @php
                    $fieldName = $field->property;

                    $column = $row[$field->id];
                @endphp
                <td
                    @if($field->type === 'currency_number')
                        @foreach($currencies as $currency)
                            data-cur_{{$currency->cur_id}}="{{$column[$currency->cur_id]}}"
                    @endforeach
                    class="currency_number"
                    @php
                        $column = $column[0];
                    @endphp
                    @endif>

                    @if($field->alias === 'number')
                        <a href="{{ route('tender.show', $number) }}"
                           class="underline text-blue-600 hover:text-blue-800 visited:text-purple-600">
                            @endif
                            {{$column}}
                            @if($field->alias === 'number')
                        </a>
                    @endif
                </td>
            @endif
        @endforeach
    </tr>
@endforeach
