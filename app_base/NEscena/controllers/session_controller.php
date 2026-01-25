<?php

//session_controller.php en app/controllers
class SessionController extends AppController
{   
    function login()
    { 
        View::template('login');

        if (Input::hasPost('login')) {
            $login = Input::post('login');

            $estado = MyAuth::check($login["usuario"], $login["password"]);

            if ($estado) {
                Redirect::to("admin");
            } else {
                $this->error = "Usuario/Password incorrecto";
            }
        }
    }

    function logout()
    { 
        MyAuth::destroy();
        Redirect::toAction('login'); 
    } 
}