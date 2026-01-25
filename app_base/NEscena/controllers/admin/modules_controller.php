<?php
/**
 */
class ModulesController extends AdminController
{
    protected function before_filter()
    {
        if ( $action = Input::post('action') ) $this->$action();
    }

    protected function after_filter()
    {
        View::setPath("admin/modules");
        View::select("index", null);
        $this->index();
    }

    public function index()
    {
        $this->modules = (new Modules)->read('local');
    }

    public function uninstall()
    {
        if ( (new Modules)->uninstall($_POST['module']) )
		    exit( Redirect::to("administration/{$_POST['module']}/uninstall") );
    }

    public function install()
    {
        if ( (new Modules)->install($_POST['module']) )
			exit( Redirect::to("administration/{$_POST['module']}/install") );
    }

    public function upload()
    {
        (new Modules)->upload($_FILES['module']);
    }

    public function remove()
    {
        (new Modules)->remove($_POST['module']);
    }
}