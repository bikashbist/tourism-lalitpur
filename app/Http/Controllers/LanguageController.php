<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    /**
     * Change application language
     */
    public function switch(Request $request, $lang)
    {
        // Validate language
        if (!in_array($lang, ['en', 'np'])) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Invalid language'], 400);
            }
            return redirect()->back()->with('error', 'Invalid language selected.');
        }
        
        // Set session
        Session::put('locale', $lang);
        
        // Set cookie for 30 days
        cookie()->queue(cookie('locale', $lang, 60 * 24 * 30));
        
        // Set application locale
        App::setLocale($lang);
        
        // For AJAX requests
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => __('messages.language_changed'),
                'locale' => $lang
            ]);
        }
        
        // For regular requests
        return redirect()->back()->with('success', __('Language changed successfully!'));
    }
    
    /**
     * Get current language
     */
    public function getCurrent()
    {
        return response()->json([
            'locale' => App::getLocale(),
            'isEnglish' => App::getLocale() === 'en',
            'isNepali' => App::getLocale() === 'np'
        ]);
    }
    
    /**
     * Get available languages
     */
    public function getLanguages()
    {
        return response()->json([
            'languages' => [
                'en' => [
                    'code' => 'en',
                    'name' => 'English',
                    'native' => 'English',
                    'flag' => '🇬🇧'
                ],
                'np' => [
                    'code' => 'np',
                    'name' => 'Nepali',
                    'native' => 'नेपाली',
                    'flag' => '🇳🇵'
                ]
            ]
        ]);
    }
}