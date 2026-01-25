<?php
/**
 */
class Modules
{
    public function uninstall($module)
    {
        $oldname = "installed.$module.zip";
        $newname = str_replace('installed.', '', $oldname);
        $dirname = $module;
        return rename(APP_PATH . "modules/$oldname", APP_PATH . "modules/$newname");
    }
     
    public function install($module)
    {
        $oldname = "$module.zip";
        $newname = "installed.$oldname";
        $dirname = $module;
         
        $zip = new ZipArchive;
        if ($zip->open(APP_PATH . "modules/$oldname") === TRUE)
        {
            $zip->extractTo(APP_PATH);
            $zip->close();
        }
        return rename(APP_PATH . "modules/$oldname", APP_PATH . "modules/$newname");
    }

    public function read($in='remoto')
    {
        $modules = [];
        if ($in == 'local')
        {
            $modules = glob(APP_PATH . "modules/*.zip");
        }
        return $modules;
    }
     
    public function upload($module)
    {   
        move_uploaded_file($module['tmp_name'], APP_PATH . "modules/{$module['name']}");
    }

    public function remove($module)
    {
        @unlink(APP_PATH . "modules/$module" . ".zip");
    }
}