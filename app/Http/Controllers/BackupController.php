<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Artisan;
use Log;
use Storage;

class BackupController extends Controller
{
    //
    var $path_view          ="admin.backup";
    var $path_controller    ="backup";
    var $title              ="backup";

    public function index()
    {
        return view($this->path_view.'.index');
    }
    public function create()
    {
        try {
            // start the backup process
            ini_set('max_execution_time', 300);
            Artisan::call('backup:run',['--only-db'=>true]);
            $output = Artisan::output();
            return $output;
            // log the results
            Log::info("\Backpack\BackupManager -- new backup started from admin interface \r\n" . $output);
            // return the results as a response to the ajax call
            //Alert::success('New backup created');
            //return "asdasd";
           return redirect()->back();
        } catch (Exception $e) {
            Flash::error($e->getMessage());
            return redirect()->back();
        }
    }
}
