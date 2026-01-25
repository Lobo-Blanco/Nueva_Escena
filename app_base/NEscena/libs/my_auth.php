<?php

class MyAuth {
    public static function check($login, $password) {
        $usuario = (new Usuarios)->getByLogin($login);  //para ActiveRecord de fabrica
        if ($usuario && $password === $usuario->password) {
            Session::set('login', $usuario->coduser);
            Session::set('id', $usuario->id);
            return true;
        } else {
            return false;
        }
    }
    
    public static function isAuth() {
        return Session::get('login') != null;
    }

    public static function get($key) {
        return Session::get($key) != null ? Session::get($key) : null;
    }

    public static function destroy() {
        Session::delete('login');
        Session::delete('id');
        return true;
    }
}