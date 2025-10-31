<?php

namespace App\Http\Controllers;

use App\Models\AnalyticsTemplate;
use Illuminate\Http\Request;

class AnalyticsTemplateController extends Controller
{
    public function create(Request $request)
    {
        $userID = $request->user()->first()->id;

        if ($request->post('forAll') == 1) {
            $userID = null;
        }

        $name = $request->post('name');
        $page_id = $request->post('page_id');

        if (!AnalyticsTemplate::where('name', $name)->where('user_id', $userID)->where('page_id', $page_id)->count()
            && !AnalyticsTemplate::where('name', $name)->whereNull('user_id')->where('page_id', $page_id)->count()) {

            AnalyticsTemplate::create([
                'name' => $name,
                'page_id' => $page_id,
                'user_id' => $userID,
                'url' => $request->post('url')
            ]);

            $result = [
                'type' => 'success',
                'title' => 'Успех!',
                'text' => "Шаблон \"{$name}\" сохранен!"
            ];
        } else {
            $result = [
                'type' => 'error',
                'title' => 'Ошибка!',
                'text' => "Шаблон \"{$name}\" уже существует."
            ];
        }
        return $result;
    }

    public function list(Request $request)
    {
        $uniqueTemplates = $request->user()->first()->analyticsTemplates()->get();
        $globalTemplates = $request->user()->first()->globalAnalyticsTemplates()->get();

        return $uniqueTemplates->merge($globalTemplates);
    }

    public function get(Request $request, $page_id)
    {
        $template = AnalyticsTemplate::find($page_id);
        if ($template->user_id === null || $template->user_id === $request->user()->first()->id) {
            return $template->url;
        }
        return false;
    }

    public function delete(Request $request, $templateID)
    {
        $userID = $request->user()->id;

        $template = AnalyticsTemplate::find($templateID);
        if ($template->isGlobal()) {
            if ($userID === 1) {
                $template->delete();
                return [
                    'type' => 'success',
                    'title' => 'Успех!',
                    'text' => "Шаблон \"{$template->name}\" удален."
                ];
            }
        } else {
            if ($userID === $template->user_id) {
                $template->delete();
                return [
                    'type' => 'success',
                    'title' => 'Успех!',
                    'text' => "Шаблон \"{$template->name}\" удален."
                ];
            }
        }

        return [
            'type' => 'error',
            'title' => 'Ошибка!',
            'text' => "Невозможно удалить шаблон."
        ];
    }
}
