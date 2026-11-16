<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
class LocaleController extends Controller {
    public function __invoke(Request $request, string $locale) {
        abort_unless(in_array($locale,['bn','en'],true),404);
        session(['locale'=>$locale]);
        App::setLocale($locale);
        return back();
    }
}
