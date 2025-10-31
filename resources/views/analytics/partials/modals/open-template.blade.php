<div id="open-template-modal" class="bg-white rounded-lg shadow-lg p-8 flex flex-col">
    @php
        $urlParts = explode('/', url()->current());
        $pageID = $urlParts[count($urlParts) - 1];

        $uniqueTemplates = Auth::user()->analyticsTemplates($pageID)->get();
        $globalTemplates = Auth::user()->globalAnalyticsTemplates($pageID)->get();
        $templates = $uniqueTemplates->merge($globalTemplates);
    @endphp
    @foreach($templates as $template)
        <div class="template-row" name="{{$template->id}}">
            <input class="template-name" value="{{$template->name}}" disabled>
            <div class="right-0">
                <button class="edit-template-btn" name="{{$template->id}}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                         fill="none" stroke="#000000" stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round">
                        <path
                            d="M20 14.66V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h5.34"></path>
                        <polygon points="18 2 22 6 12 16 8 16 8 12 18 2"></polygon>
                    </svg>
                </button>
                <button class="delete-template-btn" name="{{$template->id}}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                         fill="none" stroke="#000000" stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path
                            d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        <line x1="10" y1="11" x2="10" y2="17"></line>
                        <line x1="14" y1="11" x2="14" y2="17"></line>
                    </svg>
                </button>
                <button class="apply-template-btn text-blue-700 hover:text-white border border-blue-500
                            hover:bg-blue-600 text-xs px-5 py-2.5 text-center" name="{{$template->id}}">
                    Применить
                </button>
            </div>
        </div>
    @endforeach
</div>
