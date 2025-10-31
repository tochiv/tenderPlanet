<div id="save-template-modal" class="z-10 absolute">
    <div class="bg-white rounded-lg shadow-lg p-8 flex flex-col">
        <label for="save-template-name"> Название шаблона </label>
        <input id="save-template-name" type="text">

        <div>
            <input type="checkbox" id="save-template-unique" class="save-template-checkbox" checked>
            <label for="save-template-unique">Сохранить для меня</label>
        </div>

        <div>
            <input type="checkbox" id="save-template-global" class="save-template-checkbox">
            <label for="save-template-global">Сохранить для всех </label>
        </div>

        <button id="save-template-save-btn" class="text-blue-700 hover:text-white border border-blue-500
                            hover:bg-blue-600 text-xs px-5 py-2.5 text-center">
            Сохранить
        </button>
    </div>
</div>
